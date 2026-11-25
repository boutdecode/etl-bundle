<?php

declare(strict_types=1);

namespace BoutDeCode\ETLBundle\Tests\Integration\Minimal;

use BoutDeCode\ETLBundle\BoutDeCodeETLBundle;
use Symfony\Bundle\FrameworkBundle\FrameworkBundle;
use Symfony\Bundle\FrameworkBundle\Kernel\MicroKernelTrait;
use Symfony\Component\Config\Loader\LoaderInterface;
use Symfony\Component\DependencyInjection\Compiler\PassConfig;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\HttpKernel\Kernel;

/**
 * An application without DoctrineBundle nor API Platform, providing its own persistence.
 */
final class MinimalKernel extends Kernel
{
    use MicroKernelTrait;

    public function registerBundles(): iterable
    {
        yield new FrameworkBundle();
        yield new BoutDeCodeETLBundle();
    }

    public function getProjectDir(): string
    {
        return dirname(__DIR__, 3);
    }

    public function getCacheDir(): string
    {
        return $this->getProjectDir() . '/var/cache/minimal_' . $this->environment;
    }

    public function getLogDir(): string
    {
        return $this->getProjectDir() . '/var/log';
    }

    protected function build(ContainerBuilder $container): void
    {
        $container->addCompilerPass(new ApplicationPersistencePass(), PassConfig::TYPE_BEFORE_OPTIMIZATION, 10);
    }

    protected function configureContainer(ContainerBuilder $container, LoaderInterface $loader): void
    {
        $loader->load($this->getProjectDir() . '/src/Resources/config/config.yaml');

        $container->loadFromExtension('framework', [
            'secret' => 'test',
            'test' => true,
            'http_method_override' => false,
            'handle_all_throwables' => true,
            'php_errors' => [
                'log' => true,
            ],
            'messenger' => [
                'default_bus' => 'messenger.bus.default',
                'buses' => [
                    'messenger.bus.default' => [],
                ],
                'transports' => [
                    'sync' => 'sync://',
                    'async' => 'sync://',
                ],
            ],
        ]);

        $container->loadFromExtension('boutdecode_etl', [
            'doctrine' => [
                'enabled' => false,
            ],
        ]);
    }
}
