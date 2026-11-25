<?php

declare(strict_types=1);

namespace BoutDeCode\ETLBundle;

use BoutDeCode\ETLBundle\DependencyInjection\Compiler\DataInterfaceAliasPass;
use BoutDeCode\ETLBundle\DependencyInjection\Compiler\ExecutableStepTagPass;
use BoutDeCode\ETLBundle\DependencyInjection\Compiler\NotificationProviderTagPass;
use BoutDeCode\ETLBundle\DependencyInjection\ETLCoreExtension;
use BoutDeCode\ETLBundle\DependencyInjection\ETLExtension;
use BoutDeCode\ETLCoreBundle\CQS\Application\Operation\Command\CommandHandler;
use BoutDeCode\ETLCoreBundle\CQS\Application\Operation\Query\QueryHandler;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\ExtensionInterface;
use Symfony\Component\HttpKernel\Bundle\Bundle;

class BoutDeCodeETLBundle extends Bundle
{
    public function getContainerExtension(): ?ExtensionInterface
    {
        return new ETLExtension();
    }

    public function build(ContainerBuilder $container): void
    {
        parent::build($container);

        // Wires the etl-core library. Keeps the historical `boutdecode_etl_core` configuration key.
        $container->registerExtension(new ETLCoreExtension());

        $container->registerForAutoconfiguration(QueryHandler::class)
            ->addTag('messenger.message_handler', [
                'bus' => 'boutdecode_etl_core.query.bus',
            ]);

        $container->registerForAutoconfiguration(CommandHandler::class)
            ->addTag('messenger.message_handler', [
                'bus' => 'boutdecode_etl_core.command.bus',
            ]);

        $container->addCompilerPass(new DataInterfaceAliasPass());
        $container->addCompilerPass(new ExecutableStepTagPass());
        $container->addCompilerPass(new NotificationProviderTagPass());
    }
}
