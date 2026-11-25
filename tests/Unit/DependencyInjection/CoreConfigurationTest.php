<?php

declare(strict_types=1);

namespace BoutDeCode\ETLBundle\Tests\Unit\DependencyInjection;

use BoutDeCode\ETLBundle\DependencyInjection\CoreConfiguration;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;
use Symfony\Component\Config\Definition\Processor;

class CoreConfigurationTest extends TestCase
{
    #[Test]
    public function loggingLevelDefaultsToInfo(): void
    {
        $config = (new Processor())->processConfiguration(new CoreConfiguration(), []);

        self::assertSame('info', $config['logging']['level']);
    }

    #[Test]
    public function loggingLevelAcceptsKnownValue(): void
    {
        $config = (new Processor())->processConfiguration(new CoreConfiguration(), [[
            'logging' => [
                'level' => 'debug',
            ],
        ]]);

        self::assertSame('debug', $config['logging']['level']);
    }

    #[Test]
    public function loggingLevelRejectsUnknownValue(): void
    {
        $this->expectException(InvalidConfigurationException::class);

        (new Processor())->processConfiguration(new CoreConfiguration(), [[
            'logging' => [
                'level' => 'verbose',
            ],
        ]]);
    }

    #[Test]
    public function statisticsAreEnabledByDefault(): void
    {
        $config = (new Processor())->processConfiguration(new CoreConfiguration(), []);

        self::assertTrue($config['statistics']['enabled']);
    }

    #[Test]
    public function statisticsCanBeDisabled(): void
    {
        $config = (new Processor())->processConfiguration(new CoreConfiguration(), [[
            'statistics' => [
                'enabled' => false,
            ],
        ]]);

        self::assertFalse($config['statistics']['enabled']);
    }
}
