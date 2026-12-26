The add-on serves the `pages` collection's blueprints and views with the handles the site already uses. It has no settings: `config/aether-pages.php` is published by `php artisan vendor:publish --tag=aether-pages-config` and holds no keys.

## Blueprints

The add-on registers these under the `collections.pages` namespace, as the `pages` collection's own.

| Handle | Title |
| --- | --- |
| `basic_page` | Basic Page |
| `child_site_link` | Child Site Link |
| `department_hub` | Departmental News Hub |
| `landing_page` | Landing Page |
| `news_home` | News Home |
| `news_springboard` | News Springboard |
| `posts_category_link` | Post Category Link |

## Views

The views live under `pages/`, so an entry template names one as `pages/<handle>`.

| Handle | Source file |
| --- | --- |
| `category_index` | `resources/views/pages/category_index.antlers.html` |
| `default` | `resources/views/pages/default.antlers.html` |
| `department_hub` | `resources/views/pages/department_hub.antlers.html` |
| `news_home` | `resources/views/pages/news_home.antlers.html` |
| `news_springboard` | `resources/views/pages/news_springboard.antlers.html` |
| `page_landing` | `resources/views/pages/page_landing.antlers.html` |

The four account page templates (`account_forgot_password`, `account_login`, `account_profile` and `account_register`) are no longer here: `uams-web/aether-frontend-users` owns them, and a site that renders them needs that add-on, at v0.3.0 or later (the first release carrying them), installed before it updates this one.

The add-on's views folder is added after the site's, so a site view with the same name wins. See the [Task guide](Task-guide.md).

## Scheduled publishing

The add-on registers the `pages` collection with the scheduled-publishing registry of `uams-web/aether-publishing`, which it requires at `>=0.5.1 <1.0`. A site does not register `pages` itself.

## What stays with the host

The add-on does not hold the collection definition, the entries, the fieldsets the blueprints import, the partials the views render through, or the one-shot content migration. Two fieldsets come from `uams-web/aether-page-builder`, which this add-on requires: `landing_page` imports `aether-page-builder::page_builder`, and the `content` field of `basic_page` is `aether-page-builder::article_with_sets.article_with_sets`. The four status fields (`editors_only`, `password_protected`, `visibility_password` and `is_password_hashed`) are `aether-shared::` references to the shared status fieldset, served by `uams-web/aether-shared`, which this add-on requires at `>=0.15.0 <1.0`. `basic_page` and `landing_page` import the three SEO and sitemap fieldsets as `aether-seo::uamsweb_entry_seo_meta`, `aether-seo::uamsweb_entry_seo_robots` and `aether-seo::uamsweb_entry_sitemap`, served by `uams-web/aether-seo`, which this add-on requires at `>=0.4.1 <1.0`. The blueprints also import fieldsets such as the navigation fieldsets, and the views render through partials such as `layout/article`, all of which the site provides. The decision is recorded in [the decision log](https://github.com/UAMS-Web/aether-pages/blob/main/docs/DECISIONS.md).
