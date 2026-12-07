<?php

declare(strict_types=1);

namespace UAMSWeb\Aether\Pages\Tests\Fixtures\Arch;

use Illuminate\Support\Facades\Http;

/**
 * A class that breaks every rule in tests/Unit/ArchitectureTest.php, so each
 * rule's control can show the matcher sees a violation where one is made.
 * Nothing calls it; it exists only to be read by the architecture tests.
 */
final class Violations
{
    /**
     * Reach the network and the filesystem, and call a debug and an unsafe function.
     */
    public function violate(): void
    {
        // Call the network and the filesystem
        Http::get('https://example.com');
        file_get_contents(__FILE__);

        // Call a debug function and an unsafe one
        var_dump(exec('true'));
    }
}
