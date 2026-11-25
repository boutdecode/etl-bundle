<?php

declare(strict_types=1);

namespace BoutDeCode\ETLBundle\Tests\Unit\DependencyInjection;

use BoutDeCode\ETLBundle\DependencyInjection\ETLExtension;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;
use Symfony\Component\DependencyInjection\ContainerBuilder;

class ETLExtensionTest extends TestCase
{
    #[Test]
    public function featuresAreEnabledByDefaultWhenTheirPackagesAreInstalled(): void
    {
        $container = new ContainerBuilder();

        (new ETLExtension())->load([], $container);

        self::assertTrue($container->getParameter('boutdecode_etl.doctrine.enabled'));
        self::assertTrue($container->getParameter('boutdecode_etl.api.enabled'));
    }

    #[Test]
    public function disablingDoctrineDisablesTheApiAndTheOrmServices(): void
    {
        $container = new ContainerBuilder();

        (new ETLExtension())->load([[
            'doctrine' => [
                'enabled' => false,
            ],
        ]], $container);

        self::assertFalse($container->getParameter('boutdecode_etl.doctrine.enabled'));
        self::assertFalse($container->getParameter('boutdecode_etl.api.enabled'));
        self::assertFalse($container->hasDefinition('BoutDeCode\ETLBundle\Core\Infrastructure\Persistence\ORM\Repository\PipelineRepository'));
    }

    #[Test]
    public function theApiRequiresTheDoctrinePersistence(): void
    {
        $this->expectException(InvalidConfigurationException::class);

        (new ETLExtension())->load([[
            'doctrine' => [
                'enabled' => false,
            ],
            'api' => [
                'enabled' => true,
            ],
        ]], new ContainerBuilder());
    }
}
