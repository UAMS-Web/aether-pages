<?php

declare(strict_types=1);

namespace UAMSWeb\Aether\Pages;

use Illuminate\Contracts\Foundation\Application;
use Illuminate\Support\Facades\View;
use Statamic\Facades\Blueprint;
use Statamic\Providers\AddonServiceProvider;
use UAMSWeb\Aether\Publishing\ScheduledPublishingCollections;

/**
 * Service provider for the add-on.
 *
 * The host application discovers it through `extra.laravel.providers` in
 * `composer.json`. The add-on serves the `pages` collection's blueprints, as the
 * collection's own, and the views its entries render. The collection definition, its
 * entries and the fieldsets the blueprints import stay with the host and the add-ons
 * that own them; `docs/DECISIONS.md` records the split.
 */
class ServiceProvider extends AddonServiceProvider
{
    /**
     * The handle of the collection whose blueprints and views this add-on serves.
     */
    public const string COLLECTION = 'pages';

    /**
     * The Vite build of the Control Panel assets. `input` and `publicDirectory`
     * must match `vite.config.js`; the built files are committed under
     * `resources/dist`.
     *
     * @var array{input: list<string>, publicDirectory: string}|null
     */
    protected $vite;

    /**
     * Read the Vite build's configuration into the property Statamic's add-on provider reads.
     *
     * @param  Application  $app  The application the provider boots in.
     */
    public function __construct($app)
    {
        parent::__construct($app);

        // Set it here, where a line runs and tests/Unit/ViteBuildTest.php can pin each item
        $this->vite = [
            'input' => [
                'resources/js/cp.js',
                'resources/css/cp.css',
            ],
            'publicDirectory' => 'resources/dist',
        ];
    }

    /**
     * Name the collection for scheduled publishing, while providers register, as the registry
     * asks.
     */
    #[\Override]
    public function register(): void
    {
        // Have `uams-web/aether-publishing` schedule this collection's entries
        $this->app->make(ScheduledPublishingCollections::class)->register(self::COLLECTION);
    }

    /**
     * Boot the add-on once Statamic has booted.
     */
    public function bootAddon(): void
    {
        // Serve the blueprints as the collection's own, with their handles unchanged
        Blueprint::addNamespace('collections.'.self::COLLECTION, self::collectionBlueprintPath());

        // Serve the page templates after the host's views, so a host copy wins
        View::addLocation(self::viewsPath());
    }

    /**
     * The directory holding the `pages` collection's blueprints.
     */
    public static function collectionBlueprintPath(): string
    {
        return __DIR__.'/../resources/collection-blueprints/'.self::COLLECTION;
    }

    /**
     * The directory holding the views the `pages` entries render.
     */
    public static function viewsPath(): string
    {
        return __DIR__.'/../resources/views';
    }
}
