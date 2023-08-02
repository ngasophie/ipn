<?php

namespace App\Services\Http;

use GuzzleHttp\Promise\PromiseInterface;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Request;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

class HttpClientService
{
    /**
     * Default timeout (in seconds) for the request.
     */
    protected int $timeout = 15;

    /**
     * Default number of times to try the request.
     */
    protected int $tries = 1;

    /**
     * Default throw option
     * Whether to throw an exception when all request fail.
     */
    protected bool $throw = true;

    protected string $logPrefix = self::class;

    /**
     * @var PendingRequest
     */
    protected $pendingRequest;

    /**
     * @var Request|RequestInterface
     */
    protected $request;

    /**
     * @var Response|ResponseInterface
     */
    protected $response;

    /**
     * @var \Exception|\Throwable
     */
    protected $exception;

    protected $options = [];

    public function __construct($options = [])
    {
        $this->options   = $options;
        $this->logPrefix = '[' . config('app.name') . '] ' . class_basename(static::class);
    }

    /**
     * @param array $options
     * available options:
     * - headers: array (name => value)
     * - token: string (bearer token)
     * - auth_basic: array (username, password)
     * - cookies: array (name => value)
     * - domain: string (required if cookies is set)
     * - params: array (name => value)
     * - body_format: string (json, form, multipart)
     * - throw: bool (whether to throw an exception when all request fail)
     */
    public function call(string $method, string $url, $data = [], array $options = []): PromiseInterface|Response|null
    {
        try {
            if (!empty($options)) {
                $this->options = array_merge_recursive($this->options, $options);
            }

            $this->pendingRequest();

            $this->response = match ($method) {
                'post', 'POST' => $this->pendingRequest->post($url, $data),
                'put', 'PUT' => $this->pendingRequest->put($url, $data),
                'patch', 'PATCH' => $this->pendingRequest->patch($url, $data),
                'delete', 'DELETE' => $this->pendingRequest->delete($url, $data),
                default => $this->pendingRequest->get($url, $data),
            };

            $this->request = $this->response?->transferStats->getRequest();

            $this->saveErrorLogIfFailed();

            return $this->response;
        } catch (\Throwable $e) {
            if ($e instanceof RequestException && !empty($e->response)) {
                $this->response = $this->response ?: $e->response;
                $this->request  = $this->request ?: $e->response->transferStats->getRequest();
            }

            $this->exception = $e;
            $this->saveLog();

            return $this->handleException($e);
        }
    }

    /**
     * @return null|Response|ResponseInterface
     */
    public function handleException(\Throwable $e)
    {
        return !empty($this->response) ? $this->response : null;
    }

    protected function pendingRequest()
    {
        \Validator::validate($this->options, [
            'timeout'     => 'int',
            'retry'       => 'int',
            'throw'       => 'bool',
            'headers'     => 'array',
            'token'       => 'string',
            'auth_basic'  => 'array',
            'cookies'     => 'array',
            'domain'      => 'url',
            'params'      => 'array',
            'body_format' => 'in:json,form,multipart',
        ]);

        $this->pendingRequest = null;
        $this->request        = null;
        $this->response       = null;

        $timeout = !empty($this->options['timeout']) ? intval($this->options['timeout']) : $this->timeout;
        $retry   = !empty($this->options['retry']) ? intval($this->options['retry']) : $this->tries;
        $throw   = !empty($this->options['throw']) ? boolval($this->options['throw']) : $this->throw;

        $request = Http::timeout($timeout)
            ->withOptions(['exceptions' => $throw])
            ->retry($retry, throw: $throw);

        if (!empty($this->options['headers'])) {
            $request->withHeaders($this->options['headers']);
        }

        if (!empty($this->options['token'])) {
            $request->withToken($this->options['token']);
        } elseif (!empty($this->options['auth_basic'])) {
            $request->withBasicAuth($this->options['auth_basic']['username'], $this->options['auth_basic']['password']);
        }

        if (!empty($this->options['cookies'])) {
            $request->withCookies($this->options['cookies'], $this->options['domain'] ?? config('app.url'));
        }

        // add url query params
        if (!empty($this->options['params'])) {
            $request->withUrlParameters($this->options['params']);
        }

        if (!empty($this->options['body_format'])) {
            switch ($this->options['body_format']) {
                case 'json':
                    $request->asJson();
                    break;
                case 'form':
                    $request->asForm();
                    break;
                case 'multipart':
                    $request->asMultipart();
                    break;
                default:
                    break;
            }
        }

        $this->pendingRequest = $request;
    }

    /**
     * @param bool $always save logs always, even if request success
     */
    public function saveErrorLogIfFailed(bool $always = false): void
    {
        if ($always || $this->response->failed() || !$this->response->json('success', false)) {
            static::saveLog();
        }
    }

    /**
     * Save request/response logs.
     * Info logs will send to Kibana, error logs will send to Sentry.
     */
    public function saveLog(): void
    {
        $context = $this->dumpLogContext();
        $url     = $context['request']['url'];

        if (true !== $this->response?->json('success', false)) {
            logger()->error($this->logPrefix . ' request error: ' . $url, $context);
        } else {
            logger()->info($this->logPrefix . ' request info: ' . $url, $context);
        }
    }

    /**
     * Dump request and response to array.
     */
    public function dumpLogContext(): array
    {
        $uri    = $this->request->getUri();
        $url    = $uri->getScheme() . '://' . $uri->getHost() . $uri->getPath();
        $header = $this->request->getHeaders();

        return [
            'request_uri' => request()->getUri(),
            'auth_user'   => auth()->user()?->username,
            'trace_id'    => $this->response->json('trace_id'),
            'request'     => [
                'method' => $this->request->getMethod(),
                'url'    => $url,
                'header' => \Arr::set($header, 'Authorization', 'hidden'),
                'query'  => $uri->getQuery(),
                'body'   => json_decode($this->request->getBody(), true),
            ],
            'response'  => $this->response?->json(),
            'exception' => $this->exception?->getMessage(),
        ];
    }
}
