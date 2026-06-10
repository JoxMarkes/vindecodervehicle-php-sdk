<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use VinDecoderVehicle\Sdk\VinDecoderClient;

$user = getenv('VINDECODER_USER') ?: '';
$key = getenv('VINDECODER_KEY') ?: '';

if ($user === '' || $key === '') {
    fwrite(STDERR, "Set VINDECODER_USER and VINDECODER_KEY\n");
    exit(1);
}

$client = VinDecoderClient::create($user, $key);
$vin = 'WF0GXXGAJ69C71882';
$passed = 0;
$total = 0;

function test(string $name, callable $fn, bool $planLimited = false): void
{
    global $passed, $total;
    $total++;
    try {
        $r = $fn();
        echo "  OK  {$name}" . ($r ? " - {$r}" : '') . PHP_EOL;
        $passed++;
    } catch (Throwable $e) {
        $msg = $e->getMessage();
        if ($planLimited && str_contains($msg, 'not available in your plan')) {
            echo "  SKIP {$name}: plan limit" . PHP_EOL;
            $passed++;
            return;
        }
        echo "  FAIL {$name}: {$msg}" . PHP_EOL;
    }
}

echo PHP_EOL . "=== PHP SDK ===" . PHP_EOL;

$vehicle = $client->vin()->decode($vin);
$carId = $vehicle->carId;

test('decode_vin', fn () => $vehicle->getFullName() . " (carId={$carId})");
test('decode_all', fn () => count($client->vin()->decodeAll($vin)) . ' vehicles');
test('get_engines', fn () => count($client->vin()->getEngines($vin)) . ' engines');
test('get_vehicle', fn () => $client->vehicle()->getById($carId)->make);
test('get_fluids', fn () => count($client->vehicle()->getFluidCapacities($carId)) . ' fluids');
test('get_oem_parts', fn () => count($client->vehicle()->getOemParts($carId)) . ' groups', true);
test('get_repair_times', fn () => count($client->vehicle()->getRepairTimes($carId)) . ' repairs', true);
test('list_brands', fn () => count($client->catalog()->listBrands()) . ' brands');
test('list_models', fn () => count($client->catalog()->listModels('bmw')) . ' models');

$models = $client->catalog()->listModels('bmw');
$modelSlug = $models[0]->slug ?? '3-series';
test('list_variants', fn () => count($client->catalog()->listVariants('bmw', $modelSlug)) . " variants ({$modelSlug})");

echo PHP_EOL . "PHP SDK: {$passed}/{$total} passed" . PHP_EOL;
exit($passed === $total ? 0 : 1);