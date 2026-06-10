<?php

declare(strict_types=1);

namespace VinDecoderVehicle\Sdk;

use VinDecoderVehicle\Sdk\Exception\ApiException;
use VinDecoderVehicle\Sdk\Exception\AuthenticationException;
use VinDecoderVehicle\Sdk\Http\GuzzleHttpClient;
use VinDecoderVehicle\Sdk\Http\HttpClientInterface;
use VinDecoderVehicle\Sdk\Model\ApiResponse;
use VinDecoderVehicle\Sdk\Resource\CatalogResource;
use VinDecoderVehicle\Sdk\Resource\VehicleResource;
use VinDecoderVehicle\Sdk\Resource\VinResource;

final class VinDecoderClient
{
    public const DEFAULT_BASE_URL = 'https://vindecodervehicle.com/api/';

    private readonly VinResource $vin;
    private readonly VehicleResource $vehicle;
    private readonly CatalogResource $catalog;

    public function __construct(
        private readonly string $user,
        private readonly string $apiKey,
        private readonly HttpClientInterface $httpClient = new GuzzleHttpClient(),
        private readonly string $baseUrl = self::DEFAULT_BASE_URL,
    ) {
        $this->vin = new VinResource($this);
        $this->vehicle = new VehicleResource($this);
        $this->catalog = new CatalogResource($this);
    }

    public static function create(string $user, string $apiKey, ?string $baseUrl = null): self
    {
        return new self(
            user: $user,
            apiKey: $apiKey,
            baseUrl: $baseUrl ?? self::DEFAULT_BASE_URL,
        );
    }

    public function vin(): VinResource
    {
        return $this->vin;
    }

    public function vehicle(): VehicleResource
    {
        return $this->vehicle;
    }

    public function catalog(): CatalogResource
    {
        return $this->catalog;
    }

    /**
     * @param array<string, scalar|null> $params
     */
    public function request(array $params): ApiResponse
    {
        $query = array_merge(
            [
                'user' => $this->user,
                'key' => $this->apiKey,
            ],
            $params,
        );

        $result = $this->httpClient->get($this->baseUrl, $query);
        $status = $result['status'];
        $body = $result['body'];

        $decoded = json_decode($body, true);

        if (!is_array($decoded)) {
            throw new ApiException(
                'Invalid JSON response from VIN Decoder API.',
                $status,
            );
        }

        if ($status === 401 || $status === 403) {
            throw new AuthenticationException(
                $this->extractErrorMessage($decoded, 'Authentication failed. Check your user and API key.'),
                $status,
                $decoded,
            );
        }

        if ($status >= 400) {
            throw new ApiException(
                $this->extractErrorMessage($decoded, 'API request failed.'),
                $status,
                $decoded,
            );
        }

        $response = ApiResponse::fromArray($decoded);

        if (!$response->success) {
            throw new ApiException(
                $this->extractErrorMessage($decoded, 'API returned success=false.'),
                $status,
                $decoded,
            );
        }

        return $response;
    }

    private function extractErrorMessage(array $payload, string $fallback): string
    {
        foreach (['message', 'error', 'detail'] as $key) {
            if (!empty($payload[$key]) && is_string($payload[$key])) {
                return $payload[$key];
            }
        }

        return $fallback;
    }
}