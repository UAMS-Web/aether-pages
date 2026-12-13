<?php

declare(strict_types=1);

namespace UAMSWeb\Aether\Pages\Tests\Fixtures;

use Statamic\Entries\Entry;
use Statamic\Entries\EntryCollection;
use Statamic\Tags\Tags;

/**
 * Stands in for the posts add-on's `{{ department_hub }}` tag: a hub with no news
 * and the leadership roster a test sets.
 */
class DepartmentHubStubTag extends Tags
{
    /** @var string */
    protected static $handle = 'department_hub';

    /** @var EntryCollection<int, Entry> */
    public static EntryCollection $leadership;

    /**
     * The values the hub view reads.
     *
     * @return array<string, mixed>
     */
    public function index(): array
    {
        return [
            'is_hub' => true,
            'no_results' => true,
            'has_people' => self::$leadership->isNotEmpty(),
            'leadership' => self::$leadership,
        ];
    }
}
