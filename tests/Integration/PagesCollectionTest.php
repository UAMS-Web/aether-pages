<?php

declare(strict_types=1);

use Illuminate\Support\Facades\View;
use Illuminate\View\FileViewFinder;
use Statamic\Facades\Blueprint;
use Statamic\Facades\Fieldset;
use Statamic\Fields\Blueprint as FieldsBlueprint;
use UAMSWeb\Aether\Pages\ServiceProvider;

/**
 * The add-on serves the `pages` collection's blueprints and views with the handles the site uses.
 *
 * @command  vendor/bin/pest tests/Integration/PagesCollectionTest.php
 */
const PAGES_BLUEPRINT_HANDLES = [
    'basic_page',
    'child_site_link',
    'department_hub',
    'landing_page',
    'news_home',
    'news_springboard',
    'posts_category_link',
];

const PAGES_VIEWS = [
    'account_forgot_password',
    'account_login',
    'account_profile',
    'account_register',
    'category_index',
    'default',
    'department_hub',
    'news_home',
    'news_springboard',
    'page_landing',
];

it('serves the seven pages blueprints under their existing handles', function (): void {
    // Read the handles Statamic resolves for the collection's blueprint namespace
    $handles = Blueprint::in('collections.pages')->map->handle()->values()->sort()->values()->all();

    // Expect exactly the seven handles the site used, none renamed
    expect($handles)->toBe(PAGES_BLUEPRINT_HANDLES);
});

it('loads each blueprint with a title and fields', function (string $handle): void {
    // Resolve one blueprint through the namespace
    /** @var FieldsBlueprint $blueprint */
    $blueprint = Blueprint::in('collections.pages')->get($handle);

    // Expect it to be a blueprint carrying a title and at least one tab of fields
    expect($blueprint->title())->toBeString()->not->toBe('')
        ->and($blueprint->tabs()->count())->toBeGreaterThan(0);
})->with(PAGES_BLUEPRINT_HANDLES);

it('serves each pages view under the name an entry template names', function (string $view): void {
    // Expect the view to resolve from the add-on's views location
    expect(View::exists('pages/'.$view))->toBeTrue();
})->with(PAGES_VIEWS);

it('serves the views after the host, so a host copy wins', function (): void {
    // Read the finder's locations, which hold the host's own first
    /** @var FileViewFinder $finder */
    $finder = View::getFinder();
    $locations = array_map(realpath(...), $finder->getPaths());

    // Expect the add-on's directory to be registered, and not ahead of the application's
    $addon = realpath(ServiceProvider::viewsPath());
    expect($locations)->toContain($addon)
        ->and(array_search($addon, $locations, true))->toBe(array_key_last($locations));
});

it('ships exactly the files the provider serves', function (): void {
    // Count the shipped files in each directory
    $blueprints = glob(ServiceProvider::collectionBlueprintPath().'/*.yaml');
    $views = glob(ServiceProvider::viewsPath().'/pages/*.antlers.html');

    // Expect the counts the move recorded: 7 blueprints and 10 views
    expect($blueprints)->toHaveCount(7)->and($views)->toHaveCount(10);
});

it('imports the landing page builder field from the page builder add-on, with no host fieldset', function (): void {
    // Collect every fieldset the blueprint imports, without resolving the host's own
    /** @var FieldsBlueprint $blueprint */
    $blueprint = Blueprint::in('collections.pages')->get('landing_page');
    $imports = [];
    $contents = $blueprint->contents();
    array_walk_recursive($contents, function (mixed $value, int|string $key) use (&$imports): void {
        if ($key === 'import') {
            $imports[] = $value;
        }
    });

    // Expect the host to define no `page_builder` fieldset, so a bare import could not resolve
    expect(Fieldset::find('page_builder'))->toBeNull()
        ->and($imports)->toContain('aether-page-builder::page_builder')
        ->and($imports)->not->toContain('page_builder');

    // Resolve the namespaced import the blueprint names
    $fieldset = Fieldset::find('aether-page-builder::page_builder');

    // Expect the add-on's fieldset to carry the page builder field
    expect($fieldset)->not->toBeNull();

    /** @var list<array{handle: string}> $fields */
    $fields = $fieldset?->contents()['fields'] ?? [];
    expect(array_column($fields, 'handle'))->toContain('page_builder');
});
