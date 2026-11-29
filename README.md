# Aether Pages

The pages collection for UAMS Statamic sites. This add-on will hold the `pages` collection: its blueprint, fieldsets, views and behavior. It is being set up from [`UAMS-Web/statamic-addon-template`](https://github.com/UAMS-Web/statamic-addon-template) and holds no collection code yet; the code moves in under later tickets.

## Requirements

- PHP 8.4 or later
- Statamic 6.35 or later

## Installation

```bash
composer require uams-web/aether-pages
```

The package registers itself through `extra.laravel.providers`, so Statamic discovers it with no further step. The add-on's settings live in `config/aether-pages.php`; publish them to the host with:

```bash
php artisan vendor:publish --tag=aether-pages-config
```

## License

MIT. See [`LICENSE`](LICENSE).

## Development

Developing against a host application is covered in [the development guide](docs/DEVELOPMENT.md), and the Packagist and Marketplace steps in [the submission checklist](docs/SUBMISSION.md). The gate is `composer ci`, and the reasoning behind the repository's decisions is in [`docs/DECISIONS.md`](docs/DECISIONS.md).
