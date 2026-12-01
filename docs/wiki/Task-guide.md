Written against v0.1.0.

A site needs one of the add-on's page views to look different, without changing the add-on.

## Steps

1. Pick the view by name from [Reference](Reference.md#views), for example `default`.
2. Copy `resources/views/pages/default.antlers.html` from the installed package (`vendor/uams-web/aether-pages`) into the site at `resources/views/pages/default.antlers.html`.
3. Edit the site's copy.
4. Reload an entry that uses the view. The site's copy renders instead of the add-on's.

The add-on adds its views folder after the site's, so a view present in both places is served from the site. Delete the site's copy to return to the add-on's.

## Reference

- [Reference](Reference.md): the ten views and the view lookup order.
