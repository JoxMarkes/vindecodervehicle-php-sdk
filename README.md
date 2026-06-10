# VIN Decoder Vehicle — PHP SDK

[![CI](https://github.com/JoxMarkes/vindecodervehicle-php-sdk/actions/workflows/ci.yml/badge.svg)](https://github.com/JoxMarkes/vindecodervehicle-php-sdk/actions/workflows/ci.yml)
[![Latest Version](https://img.shields.io/packagist/v/vindecodervehicle/php-sdk.svg)](https://packagist.org/packages/vindecodervehicle/php-sdk)
[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE)
[![PHP Version](https://img.shields.io/packagist/php-v/vindecodervehicle/php-sdk.svg)](https://packagist.org/packages/vindecodervehicle/php-sdk)

Official PHP SDK for the **[VIN Decoder Vehicle API](https://vindecodervehicle.com)** — decode VINs, browse vehicle catalogs, retrieve OEM parts, fluid capacities, repair times, and engine details.

> **Español:** [README en español](README.es.md)

## Features

- Decode VIN (first match or all matches)
- Get vehicle details by `carId`
- Fluid capacities and OEM parts
- Repair times (plan-dependent)
- Browse brands, models, and variants
- Engine details by VIN
- Strongly typed PHP 8.1+ models
- Full test coverage with PHPUnit

## Requirements

- PHP 8.1 or higher
- `ext-json`
- [Guzzle](https://github.com/guzzle/guzzle) 7.x

## Installation

```bash
composer require vindecodervehicle/php-sdk
```

Get your API credentials at [vindecodervehicle.com](https://vindecodervehicle.com).

## Quick Start

```php
<?php

use VinDecoderVehicle\Sdk\VinDecoderClient;

$client = VinDecoderClient::create(
    user: 'YOUR_USER',
    apiKey: 'YOUR_API_KEY',
);

// Decode a VIN
$vehicle = $client->vin()->decode('WF0GXXGAJ69C71882');

echo $vehicle->getFullName(); // BMW 3 Coupe (E92) 316 i
echo $vehicle->make;        // BMW
echo $vehicle->year;        // 2007
echo $vehicle->carId;       // 55565
```

## API Reference

### VIN

```php
// First matching vehicle
$vehicle = $client->vin()->decode('WF0GXXGAJ69C71882');

// All matching vehicles
$vehicles = $client->vin()->decodeAll('WF0GXXGAJ69C71882');

// Engine details
$engines = $client->vin()->getEngines('WF0GXXGAJ69C71882');
```

### Vehicle by carId

```php
$vehicle = $client->vehicle()->getById(55565);
$fluids  = $client->vehicle()->getFluidCapacities(55565);
$parts   = $client->vehicle()->getOemParts(55565);
$repairs = $client->vehicle()->getRepairTimes(55565); // plan-dependent
```

### Catalog

```php
$brands   = $client->catalog()->listBrands();
$models   = $client->catalog()->listModels('bmw');
$variants = $client->catalog()->listVariants('bmw', '3-series');
```

## Environment Variables

For the included examples:

```bash
export VINDECODER_USER=your_user
export VINDECODER_KEY=your_api_key
php examples/decode-vin.php WF0GXXGAJ69C71882
```

## Error Handling

```php
use VinDecoderVehicle\Sdk\Exception\ApiException;
use VinDecoderVehicle\Sdk\Exception\AuthenticationException;
use VinDecoderVehicle\Sdk\Exception\InvalidArgumentException;

try {
    $vehicle = $client->vin()->decode('INVALID');
} catch (InvalidArgumentException $e) {
    // Invalid VIN format
} catch (AuthenticationException $e) {
    // Invalid user or API key
} catch (ApiException $e) {
    // API error (quota, plan limits, etc.)
    echo $e->getMessage();
    print_r($e->getResponseBody());
}
```

## Available Models

| Model | Description |
|-------|-------------|
| `Vehicle` | Decoded vehicle data |
| `Engine` | Engine details with attributes |
| `FluidCapacity` | Oil, coolant, brake fluid, etc. |
| `OemPartGroup` | OEM parts grouped by category |
| `RepairTime` | Labor hours for repairs |
| `Brand` | Vehicle brand |
| `VehicleModel` | Model within a brand |
| `Variant` | Model variant / trim |

## Examples

| File | Description |
|------|-------------|
| [`examples/decode-vin.php`](examples/decode-vin.php) | Basic VIN decode |
| [`examples/catalog-browse.php`](examples/catalog-browse.php) | Browse brands, models, variants |
| [`examples/full-workflow.php`](examples/full-workflow.php) | Complete workflow |

## Development

```bash
git clone https://github.com/JoxMarkes/vindecodervehicle-php-sdk.git
cd vindecodervehicle-php-sdk
composer install
composer test
```

## Official SDKs

| Language | Package | Repository |
|----------|---------|------------|
| PHP | `composer require vindecodervehicle/php-sdk` | [vindecodervehicle-php-sdk](https://github.com/JoxMarkes/vindecodervehicle-php-sdk) |
| Python | `pip install vindecodervehicle-sdk` | [vindecodervehicle-python-sdk](https://github.com/JoxMarkes/vindecodervehicle-python-sdk) |
| Node.js | `npm install @vindecodervehicle/sdk` | [vindecodervehicle-node-sdk](https://github.com/JoxMarkes/vindecodervehicle-node-sdk) |
| JavaScript | `npm install @vindecodervehicle/browser` | [vindecodervehicle-js-sdk](https://github.com/JoxMarkes/vindecodervehicle-js-sdk) |

## Links

- [API Documentation](https://vindecodervehicle.com/api/doc/)
- [Get API Key](https://vindecodervehicle.com)
- [Report Issues](https://github.com/JoxMarkes/vindecodervehicle-php-sdk/issues)

## License

This project is licensed under the [MIT License](LICENSE).