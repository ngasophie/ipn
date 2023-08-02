<?php

namespace App\Services\ExternalServices;

use GuzzleHttp\Promise\PromiseInterface;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

abstract class ExternalService
{
    // TODO: Implement trace id to tracing error request
    // TODO: Implement Interceptors to handle request and response, like logging, caching, etc

    public static int $TIMEOUT = 15;

    public static int $RETRY = 2;

    public static bool $THROW = true;

    public static function call(string $method, string $url, $data, array $options = []): PromiseInterface|Response
    {
        $request = static::pendingRequest($options);

        $response = match ($method) {
            'post', 'POST'      => $request->post($url, $data),
            'put', 'PUT'        => $request->put($url, $data),
            'patch', 'PATCH'    => $request->patch($url, $data),
            'delete', 'DELETE'  => $request->delete($url, $data),
            default             => $request->get($url, $data),
        };

        static::saveErrorLogIfFailed($response);

        return $response;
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
     */
    public static function pendingRequest(array $options = []): PendingRequest
    {
        \Validator::validate($options, [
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

        $timeout = !empty($options['timeout']) ? intval($options['timeout']) : static::$TIMEOUT;
        $retry   = !empty($options['retry']) ? intval($options['retry']) : static::$RETRY;
        $throw   = !empty($options['throw']) ? boolval($options['throw']) : static::$THROW;

        $request = Http::timeout($timeout)->retry($retry, throw: $throw);

        if (!empty($options['headers'])) {
            $request->withHeaders($options['headers']);
        }

        if (!empty($options['token'])) {
            $request->withToken($options['token']);
        } elseif (!empty($options['auth_basic'])) {
            $request->withBasicAuth($options['auth_basic']['username'], $options['auth_basic']['password']);
        }

        if (!empty($options['cookies'])) {
            $request->withCookies($options['cookies'], $options['domain'] ?? config('app.url'));
        }

        // add url query params
        if (!empty($options['params'])) {
            $request->withUrlParameters($options['params']);
        }

        if (!empty($options['body_format'])) {
            switch ($options['body_format']) {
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

        return $request;
    }

    /**
     * Dump request and response to array.
     */
    public static function dumpResponse(Response $response): array
    {
        $request = $response->transferStats->getRequest();
        $uri     = $request->getUri();
        $url     = $uri->getScheme() . '://' . $uri->getHost() . $uri->getPath();
        $header  = $request->getHeaders();

        return [
            'auth_user' => auth()->user()?->username,
            'request'   => [
                'method' => $request->getMethod(),
                'url'    => $url,
                'header' => \Arr::set($header, 'Authorization', 'hidden'),
                'query'  => $uri->getQuery(),
                'body'   => $request->getBody()->getContents(),
            ],
            'response' => $response->body(),
        ];
    }

    /**
     * Save request/response logs.
     * Info logs will send to Kibana, error logs will send to Sentry.
     *
     * @return void
     */
    public static function saveLog(Response $response)
    {
        $context = static::dumpResponse($response);
        $url     = $context['request']['url'];

        if ($response->failed()) {
            $context['exception'] = $response->toException();
        }
        if (empty($response['success'])) {
            logger()->error('[Failed] request: ' . $url, $context);
        } else {
            logger()->info('[Success] request: ' . json_encode($context));
        }
    }

    /**
     * @param bool $always save logs always, even if request success
     *
     * @return void
     */
    public static function saveErrorLogIfFailed(Response $response, bool $always = false)
    {
        if ($always || $response->failed() || empty($response['success'])) {
            static::saveLog($response);
        }
    }

    public static function handleException(\Throwable $e)
    {
        if ($e instanceof RequestException && !empty($e->response)) {
            static::saveErrorLogIfFailed($e->response, true);

            return $e->response;
        } else {
            logger()->error($e);
        }

        return null;
    }
}
