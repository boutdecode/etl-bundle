<?php

declare(strict_types=1);

namespace BoutDeCode\ETLBundle\Tests\Integration\Minimal;

use BoutDeCode\ETLBundle\DependencyInjection\Compiler\DataInterfaceAliasPass;
use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Definition;

/**
 * Registers a stub for every persistence interface that nothing implements, as the application
 * (ETL-cli, a Sylius plugin, ...) does when it does not use the Doctrine persistence of the bundle.
 */
final class ApplicationPersistencePass implements CompilerPassInterface
{
    public function process(ContainerBuilder $container): void
    {
        /** @var list<class-string> $interfaces */
        $interfaces = (new \ReflectionClassConstant(DataInterfaceAliasPass::class, 'INTERFACES'))->getValue();

        foreach ($interfaces as $interface) {
            if ($container->hasAlias($interface) || $container->hasDefinition($interface)) {
                continue;
            }

            $container->setDefinition($interface, (new Definition($interface))
                ->setFactory([StubFactory::class, 'create'])
                ->setArguments([$interface])
                ->setPublic(true));
        }
    }
}
