<?php

declare(strict_types=1);

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use UAMSWeb\Aether\Pages\Tests\Fixtures\Arch\Violations;

/**
 * Structural rules for the add-on's own code, each paired with a control that
 * shows the rule's matcher sees a known violation in tests/Fixtures/Arch.
 * `arch()` reads direct references only: a name built in a string is not seen,
 * and a namespace the autoloader cannot reach (a host's `App`) is never matched,
 * so a rule against one would pass whatever the code does (#52).
 *
 * @command  vendor/bin/pest tests/Unit/ArchitectureTest.php
 */
const ADDON_NAMESPACE = 'UAMSWeb\Aether\Pages';

const ADDON_TESTS_NAMESPACE = 'UAMSWeb\Aether\Pages\Tests';

const NETWORK_AND_FILESYSTEM = [
    'curl_init',
    'file_get_contents',
    'file_put_contents',
    'fopen',
    File::class,
    Http::class,
    Storage::class,
];

arch('the add-on calls no network or filesystem function')
    ->expect(ADDON_NAMESPACE)
    ->not->toUse(NETWORK_AND_FILESYSTEM)
    ->ignoring(ADDON_TESTS_NAMESPACE);

arch('the network check sees a facade and a function where they are used')
    ->expect(Violations::class)
    ->toUse([Http::class, 'file_get_contents']);

arch('the add-on uses no debugging or deprecated PHP')
    ->preset()->php()
    ->ignoring(ADDON_TESTS_NAMESPACE);

arch('the debugging check sees a debug function where one is called')
    ->expect('var_dump')
    ->toBeUsedIn(Violations::class);

arch('the add-on calls no unsafe function')
    ->preset()->security()
    ->ignoring(ADDON_TESTS_NAMESPACE);

arch('the unsafe-function check sees an unsafe function where one is called')
    ->expect('exec')
    ->toBeUsedIn(Violations::class);
