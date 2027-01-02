<?php

declare(strict_types=1);

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\View;
use Illuminate\View\FileViewFinder;
use Statamic\Entries\Entry;
use Statamic\Entries\EntryCollection;
use Statamic\Facades\Blueprint;
use Statamic\Facades\Collection as CollectionFacade;
use Statamic\Facades\Entry as EntryFacade;
use UAMSWeb\Aether\Pages\Tests\Fixtures\DepartmentHubStubTag;

/**
 * The Departmental News Hub leaves a person switched to "Editors Only" out of its Leadership list.
 *
 * @command  vendor/bin/pest tests/Integration/DepartmentHubViewTest.php
 */

/** Make a person who holds a leadership role, with the given switch value. */
function hubPerson(string $id, ?bool $editorsOnly): Entry
{
    $data = ['title' => 'Person '.$id];

    if ($editorsOnly !== null) {
        $data['editors_only'] = $editorsOnly;
    }

    /** @var Entry $entry */
    $entry = EntryFacade::make();
    $entry->collection('people');
    $entry->id($id);
    $entry->slug($id);
    $entry->data($data);

    // A person blueprint carrying the switch, as the people add-on's does
    $entry->blueprint(Blueprint::makeFromFields([
        'title' => ['type' => 'text'],
        'editors_only' => ['type' => 'toggle'],
    ]));

    return $entry;
}

/** Render the hub with the given leadership roster. */
function renderHub(Entry ...$leadership): string
{
    DepartmentHubStubTag::$leadership = EntryCollection::make($leadership);

    /** @var view-string $view */
    $view = 'pages/department_hub';

    return View::make($view)->render();
}

beforeEach(function (): void {
    CollectionFacade::make('people')->save();

    // The host supplies the layout partials; each stub prints only its slot
    $stubs = sys_get_temp_dir().'/aether-pages-hub-views-'.uniqid('', true);
    $this->stubs = $stubs;
    mkdir($stubs.'/layout', recursive: true);
    file_put_contents($stubs.'/layout/article.antlers.html', '{{ slot }}');
    file_put_contents($stubs.'/layout/entry-content.antlers.html', '{{ slot }}');
    $finder = View::getFinder();
    if (! $finder instanceof FileViewFinder) {
        throw new RuntimeException('The view finder cannot prepend a location.');
    }
    $finder->prependLocation($stubs);

    // The posts add-on supplies the tag
    DepartmentHubStubTag::register();
});

// Runs after a failed test too, so no run leaves its folder behind
afterEach(function (): void {
    File::deleteDirectory($this->stubs);
});

it('leaves an Editors Only person out of the leadership list', function (): void {
    $html = renderHub(hubPerson('unset', null), hubPerson('off', false), hubPerson('on', true));

    expect($html)->toContain('Leadership')
        ->toContain('Person unset')
        ->toContain('Person off')
        ->not->toContain('Person on');
});

it('prints no Leadership heading when every leader is Editors Only', function (): void {
    $html = renderHub(hubPerson('on', true));

    expect($html)->not->toContain('hub-people')
        ->not->toContain('Person on');
});
