<?php

declare(strict_types=1);

namespace BoutDeCode\ETLBundle\Tests\Integration\Minimal;

use PHPUnit\Framework\TestCase;

/**
 * Builds stubs standing in for the persistence an application would provide itself.
 */
final class StubFactory
{
    /**
     * @param class-string $interface
     */
    public static function create(string $interface): object
    {
        return (new class('stub') extends TestCase {
            /**
             * @param class-string $interface
             */
            public function make(string $interface): object
            {
                return $this->createStub($interface);
            }
        })->make($interface);
    }
}
