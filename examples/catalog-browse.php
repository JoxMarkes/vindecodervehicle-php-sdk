<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use VinDecoderVehicle\Sdk\VinDecoderClient;

$user = getenv('VINDECODER_USER') ?: 'YOUR_USER';
$key = getenv('VINDECODER_KEY') ?: 'YOUR_API_KEY';
$brand = $argv[1] ?? 'bmw';
$model = $argv[2] ?? '3-series';

$client = VinDecoderClient::create($user, $key);

echo "Brands (first 10):\n";
foreach (array_slice($client->catalog()->listBrands(), 0, 10) as $item) {
    echo "- {$item->name} ({$item->slug})\n";
}

echo "\nModels for {$brand} (first 10):\n";
foreach (array_slice($client->catalog()->listModels($brand), 0, 10) as $item) {
    echo "- {$item->name} ({$item->slug})\n";
}

echo "\nVariants for {$brand} / {$model} (first 10):\n";
foreach (array_slice($client->catalog()->listVariants($brand, $model), 0, 10) as $item) {
    echo "- {$item->fullTitle} [{$item->typeYears}]\n";
}