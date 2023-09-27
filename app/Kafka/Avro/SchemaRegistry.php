<?php

namespace App\Kafka\Avro;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SchemaRegistry
{
    private $request;
    private $domain;
    private $url;

    public function __construct()
    {
        $config         = config('kafka.schema-registry.erp');
        $username       = $config['username'];
        $password       = $config['password'];
        $this->domain   = $config['domain'];
        $this->request  = Http::withBasicAuth($username, $password)->timeout(30);
    }

    private function handleException($response): bool
    {
        if (!$response->successful()) {
            Log::error('Error when call ' . $this->url . ': ' . $response->body());

            return false;
        }

        return true;
    }

    public function getVersionSchema(string $subjectName, int|string $version = 'latest'): array
    {
        try {
            $this->url = "{$this->domain}/subjects/{$subjectName}/versions/$version";
            $response  = $this->request->get($this->url);

            $response = $this->handleException($response) ? json_decode($response->body(), true) : [];
            if (empty($response['id'])) {
                return [];
            }

            return [
                'id'     => $response['id'],
                'schema' => \AvroSchema::parse($response['schema']),
            ];
        } catch (\Throwable $e) {
            report($e);

            return [];
        }
    }
}
