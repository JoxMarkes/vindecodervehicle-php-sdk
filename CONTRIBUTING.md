# Contributing

Thank you for contributing to the VIN Decoder Vehicle PHP SDK.

## Development Setup

```bash
git clone https://github.com/JoxMarkes/vindecodervehicle-php-sdk.git
cd vindecodervehicle-php-sdk
composer install
composer test
```

## Pull Requests

1. Fork the repository
2. Create a feature branch: `git checkout -b feature/my-change`
3. Write or update tests for your changes
4. Ensure `composer test` passes
5. Submit a pull request with a clear description

## Code Style

- PHP 8.1+ with `declare(strict_types=1);`
- PSR-4 autoloading
- Typed properties and return types where possible
- Keep changes focused and minimal