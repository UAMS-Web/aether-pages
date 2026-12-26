One entry per symptom, as you meet it: the message or behavior, its cause, and the fix.

- [The site's own view is not used, or the add-on's is](#the-sites-own-view-is-not-used-or-the-add-ons-is)
- [A blueprint fails to load a fieldset](#a-blueprint-fails-to-load-a-fieldset)
- [Fixed](#fixed)

## The site's own view is not used, or the add-on's is

A page renders the add-on's markup although the site has a copy of the view, or the reverse.

**Cause:** the site's `resources/views/` is searched first and the add-on's views folder last, so the site's copy wins only when its path matches exactly: `resources/views/pages/<handle>.antlers.html`.

**Fix:** check the copy's folder and file name against the handle in [Reference](Reference.md#views).

## A blueprint fails to load a fieldset

A blueprint of the `pages` collection names a fieldset the site does not define (for example a navigation fieldset).

**Cause:** the add-on serves the blueprints but not most of the fieldsets they import. The page builder and `article_with_sets` fieldsets come with `uams-web/aether-page-builder`, the status fieldset comes with `uams-web/aether-shared`, and the SEO and sitemap fieldsets come with `uams-web/aether-seo`; the site provides the rest.

**Fix:** add the missing fieldset to the site, or install the add-on that provides it. See [what stays with the host](Reference.md#what-stays-with-the-host).

## Fixed

Problems fixed in a release stay here, with the release that fixed them, instead of being deleted.

### `landing_page` named a `page_builder` fieldset the site did not have

Fixed in v0.1.3. Earlier releases imported the fieldset by its bare handle, which resolves only from the site's own `resources/fieldsets`.
