<?php

declare(strict_types=1);

use Illuminate\Support\Facades\View;
use Illuminate\View\FileViewFinder;
use Statamic\Facades\Blueprint;
use Statamic\Facades\Fieldset;
use Statamic\Fields\Blueprint as FieldsBlueprint;
use Statamic\Fields\Fields;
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

    // Expect the counts after the account templates moved out: 7 blueprints and 6 views
    expect($blueprints)->toHaveCount(7)->and($views)->toHaveCount(6);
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

it('points the basic page content field at the page builder add-on, with no host fieldset', function (): void {
    // Collect every field reference the blueprint makes, without resolving the host's own
    /** @var FieldsBlueprint $blueprint */
    $blueprint = Blueprint::in('collections.pages')->get('basic_page');
    $references = [];
    $contents = $blueprint->contents();
    array_walk_recursive($contents, function (mixed $value, int|string $key) use (&$references): void {
        if ($key === 'field' && is_string($value)) {
            $references[] = $value;
        }
    });

    // Expect the host to define no `uamsweb_common` fieldset, so a bare reference could not resolve
    expect(Fieldset::find('uamsweb_common'))->toBeNull()
        ->and($references)->toContain('aether-page-builder::article_with_sets.article_with_sets')
        ->and($references)->not->toContain('uamsweb_common.article_with_sets');

    // Resolve the namespaced fieldset the reference names
    $fieldset = Fieldset::find('aether-page-builder::article_with_sets');

    // Expect it to carry the field under the same handle, as the add-on's own fieldtype
    expect($fieldset)->not->toBeNull();

    /** @var list<array{handle: string, field: array{type: string}}> $fields */
    $fields = $fieldset?->contents()['fields'] ?? [];
    expect(array_column($fields, 'handle'))->toBe(['article_with_sets'])
        ->and($fields[0]['field']['type'] ?? null)->toBe('aether_article_with_sets');
});

it('resolves every namespaced field reference in the blueprints to a field the add-on serves', function (): void {
    // Collect the `field:` references, across all seven blueprints, that name an add-on namespace
    $references = [];
    foreach (PAGES_BLUEPRINT_HANDLES as $handle) {
        /** @var FieldsBlueprint $blueprint */
        $blueprint = Blueprint::in('collections.pages')->get($handle);
        $contents = $blueprint->contents();
        array_walk_recursive($contents, function (mixed $value, int|string $key) use (&$references): void {
            if ($key === 'field' && is_string($value) && str_contains($value, '::')) {
                $references[] = $value;
            }
        });
    }

    // Expect at least the basic page's reference, so an empty walk cannot pass
    expect($references)->toContain('aether-page-builder::article_with_sets.article_with_sets')
        ->and($references)->toContain('aether-shared::uamsweb_common_status.editors_only');

    // Expect each to name a fieldset that resolves and a handle that fieldset carries
    foreach ($references as $reference) {
        [$fieldsetHandle, $fieldHandle] = explode('.', $reference, 2);

        /** @var list<array{handle: string}> $fields */
        $fields = Fieldset::find($fieldsetHandle)?->contents()['fields'] ?? [];
        expect(array_column($fields, 'handle'))->toContain($fieldHandle);
    }
});

it('points every status field reference at the shared add-on, with no bare reference left', function (): void {
    // Collect every `field:` reference across all seven blueprints, resolving none of them
    $references = [];
    foreach (PAGES_BLUEPRINT_HANDLES as $handle) {
        /** @var FieldsBlueprint $blueprint */
        $blueprint = Blueprint::in('collections.pages')->get($handle);
        $contents = $blueprint->contents();
        array_walk_recursive($contents, function (mixed $value, int|string $key) use (&$references): void {
            if ($key === 'field' && is_string($value)) {
                $references[] = $value;
            }
        });
    }

    // Expect the four status handles to be reached only through the shared add-on's namespace
    $bare = array_filter($references, static fn (string $reference): bool => str_starts_with($reference, 'uamsweb_common_status.'));
    expect(array_values($bare))->toBe([])
        ->and(array_count_values($references)['aether-shared::uamsweb_common_status.editors_only'] ?? 0)->toBe(4)
        ->and(array_count_values($references)['aether-shared::uamsweb_common_status.password_protected'] ?? 0)->toBe(2)
        ->and(array_count_values($references)['aether-shared::uamsweb_common_status.visibility_password'] ?? 0)->toBe(2)
        ->and(array_count_values($references)['aether-shared::uamsweb_common_status.is_password_hashed'] ?? 0)->toBe(2);
});

it('leaves no blueprint naming the removed status fields, and gives each former one the "Editors Only" switch', function (): void {
    // Read each blueprint's full contents, so a handle, a reference and a condition are all covered
    $switched = [];
    foreach (PAGES_BLUEPRINT_HANDLES as $handle) {
        /** @var FieldsBlueprint $blueprint */
        $blueprint = Blueprint::in('collections.pages')->get($handle);
        $contents = json_encode($blueprint->contents(), JSON_THROW_ON_ERROR);

        expect($contents)->not->toContain('status_and_visibility')
            ->and($contents)->not->toContain('date_scheduled');

        if (str_contains($contents, 'aether-shared::uamsweb_common_status.editors_only')) {
            $switched[] = $handle;
        }
    }

    // Expect the four blueprints that had "Status and Visibility" to carry the switch
    expect($switched)->toEqualCanonicalizing(['basic_page', 'landing_page', 'child_site_link', 'posts_category_link']);
});

it('takes the SEO and sitemap fields from the SEO add-on, with no host fieldset', function (string $handle): void {
    // Collect every fieldset the blueprint imports, without resolving the host's own
    /** @var FieldsBlueprint $blueprint */
    $blueprint = Blueprint::in('collections.pages')->get($handle);
    $imports = [];
    $contents = $blueprint->contents();
    array_walk_recursive($contents, function (mixed $value, int|string $key) use (&$imports): void {
        if ($key === 'import' && is_string($value)) {
            $imports[] = $value;
        }
    });

    // Expect the three namespaced imports, and no bare one a host fieldset would have to answer
    expect($imports)->toContain('aether-seo::uamsweb_entry_seo_meta', 'aether-seo::uamsweb_entry_seo_robots', 'aether-seo::uamsweb_entry_sitemap')
        ->and(array_intersect($imports, ['uamsweb_entry_seo_meta', 'uamsweb_entry_seo_robots', 'uamsweb_entry_sitemap']))->toBe([]);

    // Resolve the blueprint's own SEO imports into fields
    $seo = array_filter($imports, static fn (string $import): bool => str_starts_with($import, 'aether-seo::'));
    $fields = new Fields(array_map(static fn (string $import): array => ['import' => $import], array_values($seo)));

    // Expect one field from each of the add-on's three fieldsets
    expect($fields->all()->keys()->all())->toContain('canonical_from_origin', 'robots_index_meta', 'include_in_xml_sitemap');
})->with(['basic_page', 'landing_page']);
