<?php

declare(strict_types=1);

namespace BoutDeCode\ETLBundle\Tests\Unit\DependencyInjection;

use BoutDeCode\ETLBundle\DependencyInjection\CoreConfiguration;
use BoutDeCode\ETLBundle\DependencyInjection\ETLCoreExtension;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\ContainerBuilder;

final class ETLCoreExtensionTest extends TestCase
{
    #[Test]
    public function itValidatesItsKeyAgainstTheCoreConfiguration(): void
    {
        $extension = new ETLCoreExtension();

        self::assertInstanceOf(CoreConfiguration::class, $extension->getConfiguration([], new ContainerBuilder()));
    }

    #[Test]
    public function itExposesTheNotificationsOptionsAsParameters(): void
    {
        $container = new ContainerBuilder();
        $container->registerExtension(new ETLCoreExtension());
        $container->loadFromExtension('boutdecode_etl_core', [
            'notifications' => [
                'email' => [
                    'from' => 'noreply@example.org',
                    'to' => ['ops@example.org'],
                ],
            ],
        ]);
        $container->getCompilerPassConfig()->setRemovingPasses([]);
        $container->getCompilerPassConfig()->setAfterRemovingPasses([]);
        $container->getCompilerPassConfig()->setOptimizationPasses([]);
        $container->compile();

        self::assertSame('noreply@example.org', $container->getParameter('boutdecode_etl_core.notifications.email.from'));
        self::assertSame(['ops@example.org'], $container->getParameter('boutdecode_etl_core.notifications.email.to'));
    }
}
