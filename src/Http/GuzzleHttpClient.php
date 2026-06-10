<?php

declare(strict_types=1);

namespace VinDecoderVehicle\Sdk\Http;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use VinDecoderVehicle\Sdk\Exception\NetworkException;

final class GuzzleHttpClient implements HttpClientInterface
{
    public function __construct(
        private readonly Client $client = new Client(),
    ) {
    }

    public function get(string $url, array $query = []): array
    {
        try {
            $response = $this->client->request('GET', $url, [
                'query' => $query,
                'headers' => [
                    'Accept' => 'application/json',
                    'User-Agent' => 'vindecodervehicle-php-sdk/1.0',
                ],
                'http_errors' => false,
                'timeout' => 30,
            ]);

            return [
                'status' => $response->getStatusCode(),
                'body' => (string) $response->getBody(),
            ];
        } catch (GuzzleException $exception) {
            throw new NetworkException(
                'Network error while calling VIN Decoder API: ' . $exception->getMessage(),
                0,
                $exception,
            );
        }
    }
}