<?php

declare(strict_types=1);

namespace VinDecoderVehicle\Sdk\Resource;

use VinDecoderVehicle\Sdk\Exception\InvalidArgumentException;
use VinDecoderVehicle\Sdk\Model\Brand;
use VinDecoderVehicle\Sdk\Model\Variant;
use VinDecoderVehicle\Sdk\Model\VehicleModel;
use VinDecoderVehicle\Sdk\VinDecoderClient;

final class CatalogResource
{
    public function __construct(
        private readonly VinDecoderClient $client,
    ) {
    }

    /**
     * @return Brand[]
     */
    public function listBrands(): array
    {
        $response = $this->client->request(['brands' => 1]);

        if (!is_array($response->data)) {
            return [];
        }

        return array_map(
            static fn (array $item): Brand => Brand::fromArray($item),
            $response->data,
        );
    }

    /**
     * @return VehicleModel[]
     */
    public function listModels(string $brand): array
    {
        $brand = $this->normalizeSlug($brand, 'brand');

        $response = $this->client->request([
            'brand' => $brand,
            'models' => 1,
        ]);

        if (!is_array($response->data)) {
            return [];
        }

        return array_map(
            static fn (array $item): VehicleModel => VehicleModel::fromArray($item),
            $response->data,
        );
    }

    /**
     * @return Variant[]
     */
    public function listVariants(string $brand, string $model): array
    {
        $brand = $this->normalizeSlug($brand, 'brand');
        $model = $this->normalizeSlug($model, 'model');

        $response = $this->client->request([
            'brand' => $brand,
            'model' => $model,
            'variants' => 1,
        ]);

        if (!is_array($response->data)) {
            return [];
        }

        return array_map(
            static fn (array $item): Variant => Variant::fromArray($item),
            $response->data,
        );
    }

    private function normalizeSlug(string $value, string $field): string
    {
        $normalized = strtolower(trim($value));

        if ($normalized === '') {
            throw new InvalidArgumentException(sprintf('%s must not be empty.', $field));
        }

        return $normalized;
    }
}