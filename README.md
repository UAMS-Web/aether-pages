# Aether Pages

The pages collection for UAMS Statamic sites. This add-on serves the `pages` collection's seven blueprints (`basic_page`, `child_site_link`, `department_hub`, `landing_page`, `news_home`, `news_springboard` and `posts_category_link`) and the six views its entries render, with every handle and route unchanged. The collection definition, its entries, the fieldsets the blueprints import and the one-shot content migration stay with the host and the add-ons that own them; [`docs/DECISIONS.md`](docs/DECISIONS.md) records the split.

## Requirements

- PHP 8.4 or later
- Statamic 6.43.2 or later
- [`uams-web/aether-page-builder`](https://github.com/UAMS-Web/aether-page-builder), which Composer installs with this package
- [`uams-web/aether-publishing`](https://github.com/UAMS-Web/aether-publishing) `>=0.5.1 <1.0`, which Composer installs with this package; the add-on registers the `pages` collection for its scheduled publishing
- [`uams-web/aether-seo`](https://github.com/UAMS-Web/aether-seo) `>=0.4.1 <1.0`, which Composer installs with this package; `basic_page` and `landing_page` import its SEO and sitemap fieldsets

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
