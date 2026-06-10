<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use VinDecoderVehicle\Sdk\VinDecoderClient;

$user = getenv('VINDECODER_USER') ?: 'YOUR_USER';
$key = getenv('VINDECODER_KEY') ?: 'YOUR_API_KEY';
$vin = $argv[1] ?? 'WF0GXXGAJ69C71882';

$client = VinDecoderClient::create($user, $key);

echo "=== Decode VIN ===\n";
$vehicle = $client->vin()->decode($vin);
echo "{$vehicle->getFullName()} (carId: {$vehicle->carId})\n\n";

echo "=== Fluid capacities ===\n";
foreach (array_slice($client->vehicle()->getFluidCapacities($vehicle->carId), 0, 5) as $fluid) {
    echo "- {$fluid->item}: {$fluid->value} {$fluid->quantityUnit}\n";
}

echo "\n=== OEM parts (first group) ===\n";
$groups = $client->vehicle()->getOemParts($vehicle->carId);
if ($groups !== []) {
    $group = $groups[0];
    echo "{$group->group} > {$group->name}\n";
    foreach (array_slice($group->parts, 0, 5) as $part) {
        echo "- {$part->manufacturer}: {$part->oeNumber}\n";
    }
}

echo "\n=== Engines by VIN ===\n";
foreach (array_slice($client->vin()->getEngines($vin), 0, 3) as $engine) {
    echo "- {$engine->brand} {$engine->model} {$engine->description}";
    if ($engine->getEngineCode() !== null) {
        echo " [{$engine->getEngineCode()}]";
    }
    echo "\n";
}