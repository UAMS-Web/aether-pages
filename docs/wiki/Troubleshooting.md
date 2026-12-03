Written against v0.1.2.

One entry per symptom, as you meet it: the message or behavior, its cause, and the fix.

- [The site's own view is not used, or the add-on's is](#the-sites-own-view-is-not-used-or-the-add-ons-is)
- [A blueprint fails to load a fieldset](#a-blueprint-fails-to-load-a-fieldset)
- [Fixed](#fixed)

## The site's own view is not used, or the add-on's is

A page renders the add-on's markup although the site has a copy of the view, or the reverse.

**Cause:** the site's `resources/views/` is searched first and the add-on's views folder last, so the site's copy wins only when its path matches exactly: `resources/views/pages/<handle>.antlers.html`.

**Fix:** check the copy's folder and file name against the handle in [Reference](Reference.md#views).

## A blueprint fails to load a fieldset

A blueprint of the `pages` collection names a fieldset the site does not define (for example `page_builder`, or an SEO or navigation fieldset).

**Cause:** the add-on serves the blueprints but not the fieldsets they import. The site provides them.

**Fix:** add the missing fieldset to the site, or install the add-on that provides it. See [what stays with the host](Reference.md#what-stays-with-the-host).

## Fixed

Problems fixed in a release stay here, with the release that fixed them, instead of being deleted. None yet.
