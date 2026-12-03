Written against v0.1.2.

By the end of this page a `pages` entry in the Control Panel offers the add-on's blueprints, and a view the add-on serves renders for it.

It assumes the add-on is installed (see [Installation (README)](https://github.com/UAMS-Web/aether-pages#installation)) in a Statamic 6 site that already defines a `pages` collection, together with the fieldsets and page builder the blueprints import (see [Reference](Reference.md#what-stays-with-the-host)).

## 1. Check the blueprints

In the Control Panel, open the `pages` collection and choose to create an entry. The blueprint picker lists the seven blueprints the add-on serves: Basic Page, Child Site Link, Departmental News Hub, Landing Page, News Home, News Springboard and Post Category Link. The add-on registers them as the collection's own, so no blueprint file is needed in the site's `resources/blueprints/collections/pages/` folder.

## 2. Create an entry

Pick a blueprint, fill in the title, and save. The entry is stored by the site, in the `pages` collection, exactly as before: the add-on holds no entries.

## 3. View the page

Visit the entry on the front end. An entry's template names one of the ten views under `pages/` (for example `pages/default`), and Statamic resolves it from the site's own `resources/views/` first and from the add-on second. With no copy in the site, the add-on's view renders.

**Note:** the views render through partials such as `layout/article` and `layout/entry-content`, which the site provides. A site without them cannot render these views.

## Go further

- [Task guide](Task-guide.md): replace one of the add-on's views with a copy in the site.
- [Reference](Reference.md): every blueprint and view by handle.
