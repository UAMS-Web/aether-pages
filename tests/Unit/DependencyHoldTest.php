<?php

declare(strict_types=1);

/**
 * Holds `composer.lock` below `statamic/cms` 6.44.0 (#93, #36).
 *
 * The `ignore` entry in `.github/dependabot.yml` does not do this alone. Dependabot updates a
 * package with `composer update <name> --with-all-dependencies`, which may move a package that
 * `composer.json` requires as long as the constraint allows it, so an update of another package
 * that requires `statamic/cms` can move it past the ignored version (#90). `composer.json` keeps
 * the open constraint, because a narrower one would bind every site that installs this add-on.
 *
 * Delete this file when the hold lifts, with the `ignore` entry.
 *
 * @command  vendor/bin/pest tests/Unit/DependencyHoldTest.php
 */

/**
 * The reason a lock breaks the hold, or null when it keeps it.
 *
 * @param  array<mixed>  $lock  A decoded `composer.lock`.
 * @return ?string What is wrong with the lock, if anything.
 */
function statamicHoldViolation(array $lock): ?string
{
    // Look for the package among both the runtime and the development packages
    $packages = array_merge((array) ($lock['packages'] ?? []), (array) ($lock['packages-dev'] ?? []));
    foreach ($packages as $package) {
        if (! is_array($package) || ($package['name'] ?? null) !== 'statamic/cms') {
            continue;
        }

        $version = $package['version'] ?? null;
        if (! is_string($version)) {
            return 'statamic/cms has no version in composer.lock';
        }

        // The `-dev` suffix sorts below every 6.44.0 pre-release, so those are refused too
        return version_compare(ltrim($version, 'v'), '6.44.0-dev', '<')
            ? null
            : "statamic/cms {$version} is past the 6.43.x hold (#36)";
    }

    // A lock without the package shows nothing, so it does not count as keeping the hold
    return 'statamic/cms is not in composer.lock';
}

/**
 * The lock as committed at `HEAD`, or the file on disk when `git` cannot read it.
 *
 * The shared chain's `compatibility-highest` job raises `statamic/cms` in the runner's working tree
 * and then runs this suite, so the file on disk there is not the lock the hold is about. The
 * committed lock is.
 *
 * @return string The contents of `composer.lock`.
 */
function committedLockContents(): string
{
    // Ask git for the committed file, quietly, from the repository root
    $root = dirname(__DIR__, 2);
    $committed = shell_exec('git -C '.escapeshellarg($root).' show HEAD:composer.lock 2>/dev/null');

    // Fall back to the file on disk where there is no repository to ask (an installed copy)
    return is_string($committed) && $committed !== '' ? $committed : (string) file_get_contents($root.'/composer.lock');
}

it('keeps the locked statamic/cms below 6.44.0', function (): void {
    // Read the committed composer.lock and confirm it was readable
    $contents = committedLockContents();
    expect($contents)->not->toBe('');

    // Decode it and expect no violation
    $lock = json_decode($contents, true, flags: JSON_THROW_ON_ERROR);
    expect(statamicHoldViolation((array) $lock))->toBeNull();
});

it('refuses a lock that moved statamic/cms past the hold', function (string $version): void {
    $lock = ['packages' => [['name' => 'statamic/cms', 'version' => $version]]];

    expect(statamicHoldViolation($lock))->toBe("statamic/cms {$version} is past the 6.43.x hold (#36)");
})->with([
    'the first held release' => 'v6.44.0',
    'the move #90 made' => 'v6.44.3',
    'a held pre-release' => 'v6.44.0-beta.1',
    'a later major' => 'v7.0.0',
]);

it('accepts a 6.43 release', function (): void {
    expect(statamicHoldViolation(['packages' => [['name' => 'statamic/cms', 'version' => 'v6.43.9']]]))->toBeNull();
});

it('does not read a lock without statamic/cms as keeping the hold', function (): void {
    expect(statamicHoldViolation(['packages' => []]))->toBe('statamic/cms is not in composer.lock');
});
