# VIN Decoder Vehicle — SDK PHP

[![CI](https://github.com/JoxMarkes/vindecodervehicle-php-sdk/actions/workflows/ci.yml/badge.svg)](https://github.com/JoxMarkes/vindecodervehicle-php-sdk/actions/workflows/ci.yml)
[![Última versión](https://img.shields.io/packagist/v/vindecodervehicle/php-sdk.svg)](https://packagist.org/packages/vindecodervehicle/php-sdk)
[![Licencia: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE)

SDK oficial en PHP para la **[API de VIN Decoder Vehicle](https://vindecodervehicle.com)** — decodifica VINs, consulta catálogos de vehículos, piezas OEM, capacidades de fluidos, tiempos de reparación y detalles de motor.

> **English:** [English README](README.md)

## Características

- Decodificación de VIN (primer resultado o todos)
- Consulta de vehículo por `carId`
- Capacidades de fluidos y piezas OEM
- Tiempos de reparación (según plan)
- Navegación por marcas, modelos y variantes
- Detalles de motor por VIN
- Modelos tipados en PHP 8.1+
- Tests con PHPUnit y CI en GitHub Actions

## Instalación

```bash
composer require vindecodervehicle/php-sdk
```

Obtén tus credenciales en [vindecodervehicle.com](https://vindecodervehicle.com).

## Inicio rápido

```php
<?php

use VinDecoderVehicle\Sdk\VinDecoderClient;

$client = VinDecoderClient::create(
    user: 'TU_USUARIO',
    apiKey: 'TU_API_KEY',
);

$vehicle = $client->vin()->decode('WF0GXXGAJ69C71882');

echo $vehicle->getFullName(); // BMW 3 Coupe (E92) 316 i
echo $vehicle->make;        // BMW
echo $vehicle->year;        // 2007
echo $vehicle->carId;       // 55565
```

## Referencia de la API

### VIN

```php
$vehicle  = $client->vin()->decode('WF0GXXGAJ69C71882');
$vehicles = $client->vin()->decodeAll('WF0GXXGAJ69C71882');
$engines  = $client->vin()->getEngines('WF0GXXGAJ69C71882');
```

### Vehículo por carId

```php
$vehicle = $client->vehicle()->getById(55565);
$fluids  = $client->vehicle()->getFluidCapacities(55565);
$parts   = $client->vehicle()->getOemParts(55565);
$repairs = $client->vehicle()->getRepairTimes(55565);
```

### Catálogo

```php
$brands   = $client->catalog()->listBrands();
$models   = $client->catalog()->listModels('bmw');
$variants = $client->catalog()->listVariants('bmw', '3-series');
```

## Variables de entorno

```bash
export VINDECODER_USER=tu_usuario
export VINDECODER_KEY=tu_api_key
php examples/decode-vin.php WF0GXXGAJ69C71882
```

## Manejo de errores

```php
use VinDecoderVehicle\Sdk\Exception\ApiException;
use VinDecoderVehicle\Sdk\Exception\AuthenticationException;
use VinDecoderVehicle\Sdk\Exception\InvalidArgumentException;

try {
    $vehicle = $client->vin()->decode('INVALID');
} catch (InvalidArgumentException $e) {
    // VIN inválido
} catch (AuthenticationException $e) {
    // Credenciales incorrectas
} catch (ApiException $e) {
    // Error de la API
}
```

## Ejemplos incluidos

| Archivo | Descripción |
|---------|-------------|
| [`examples/decode-vin.php`](examples/decode-vin.php) | Decodificar un VIN |
| [`examples/catalog-browse.php`](examples/catalog-browse.php) | Explorar catálogo |
| [`examples/full-workflow.php`](examples/full-workflow.php) | Flujo completo |

## Desarrollo

```bash
git clone https://github.com/JoxMarkes/vindecodervehicle-php-sdk.git
cd vindecodervehicle-php-sdk
composer install
composer test
```

## Enlaces

- [Documentación de la API](https://vindecodervehicle.com/api/doc/)
- [Obtener API Key](https://vindecodervehicle.com)
- [Reportar problemas](https://github.com/JoxMarkes/vindecodervehicle-php-sdk/issues)

## Licencia

Proyecto bajo [licencia MIT](LICENSE).