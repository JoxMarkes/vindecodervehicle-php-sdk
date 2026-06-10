<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use VinDecoderVehicle\Sdk\VinDecoderClient;

$user = getenv('VINDECODER_USER') ?: 'YOUR_USER';
$key = getenv('VINDECODER_KEY') ?: 'YOUR_API_KEY';
$vin = $argv[1] ?? 'WF0GXXGAJ69C71882';

$client = VinDecoderClient::create($user, $key);

$vehicle = $client->vin()->decode($vin);

echo "VIN: {$vin}\n";
echo "Vehicle: {$vehicle->getFullName()}\n";
echo "Year: {$vehicle->year} - {$vehicle->yearEnd}\n";
echo "Body: {$vehicle->body}\n";
echo "Fuel: {$vehicle->fuel}\n";
echo "Engine: {$vehicle->engine}\n";
echo "Power: {$vehicle->powerHpFrom} HP\n";
echo "carId: {$vehicle->carId}\n";