<?php

declare(strict_types=1);

namespace VinDecoderVehicle\Sdk\Tests;

use VinDecoderVehicle\Sdk\Http\HttpClientInterface;

final class MockHttpClient implements HttpClientInterface
{
    /** @var array<int, array{status: int, body: string}> */
    private array $responses = [];

    private int $callIndex = 0;

    public function queue(int $status, array $payload): void
    {
        $this->responses[] = [
            'status' => $status,
            'body' => json_encode($payload, JSON_THROW_ON_ERROR),
        ];
    }

    public function get(string $url, array $query = []): array
    {
        if (!isset($this->responses[$this->callIndex])) {
            throw new \RuntimeException('No mock response queued.');
        }

        return $this->responses[$this->callIndex++];
    }
}