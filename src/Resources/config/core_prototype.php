<?php

declare(strict_types=1);

use BoutDeCode\ETLCoreBundle\Core\Domain\DTO\Context;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

// The etl-core sources live in vendor/, so the prototype path cannot be a relative YAML resource.
return static function (ContainerConfigurator $container): void {
    $coreSourceDir = dirname((string) (new ReflectionClass(Context::class))->getFileName(), 4);

    $services = $container->services()
        ->defaults()
        ->autowire()
        ->autoconfigure()
        ->private();

    $services->load('BoutDeCode\\ETLCoreBundle\\', $coreSourceDir . '/')
        ->exclude([
            $coreSourceDir . '/DependencyInjection/',
            $coreSourceDir . '/BoutDeCodeETLCoreBundle.php',
            $coreSourceDir . '/Resources/',
        ]);
};
