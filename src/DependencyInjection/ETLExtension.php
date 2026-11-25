<?php

declare(strict_types=1);

namespace BoutDeCode\ETLBundle\DependencyInjection;

use ApiPlatform\Symfony\Bundle\ApiPlatformBundle;
use Doctrine\Bundle\DoctrineBundle\DoctrineBundle;
use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;
use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\Extension;
use Symfony\Component\DependencyInjection\Extension\PrependExtensionInterface;
use Symfony\Component\DependencyInjection\Loader\YamlFileLoader;

final class ETLExtension extends Extension implements PrependExtensionInterface
{
    public function getAlias(): string
    {
        return 'boutdecode_etl';
    }

    public function prepend(ContainerBuilder $container): void
    {
        $features = $this->resolveFeatures($container->getExtensionConfig($this->getAlias()));

        if ($features['api'] && $container->hasExtension('api_platform')) {
            $container->prependExtensionConfig('api_platform', [
                'mapping' => [
                    'paths' => [
                        __DIR__ . '/../Core/Infrastructure/Persistence/ORM/Entity',
                        __DIR__ . '/../Run/Infrastructure/Persistence/ORM/Entity',
                        __DIR__ . '/../Statistics/Infrastructure/Persistence/ORM/Entity',
                        __DIR__ . '/../ETL/Infrastructure/Api/Resource',
                    ],
                ],
            ]);
        }

        if (! $features['doctrine'] || ! $container->hasExtension('doctrine')) {
            return;
        }

        $mappings = [];
        foreach (['Core', 'Run', 'Statistics'] as $context) {
            $mappings['BoutDeCodeETL' . $context] = [
                'type' => 'attribute',
                'is_bundle' => false,
                'dir' => __DIR__ . '/../' . $context . '/Infrastructure/Persistence/ORM/Entity',
                'prefix' => 'BoutDeCode\\ETLBundle\\' . $context . '\\Infrastructure\\Persistence\\ORM\\Entity',
                'alias' => 'BoutDeCodeETL' . $context,
            ];
        }

        $container->prependExtensionConfig('doctrine', [
            'orm' => [
                'mappings' => $mappings,
            ],
        ]);
    }

    /**
     * @param array<array<string, mixed>> $configs
     */
    public function load(array $configs, ContainerBuilder $container): void
    {
        $features = $this->resolveFeatures($configs);

        $container->setParameter('boutdecode_etl.doctrine.enabled', $features['doctrine']);
        $container->setParameter('boutdecode_etl.api.enabled', $features['api']);

        $loader = new YamlFileLoader($container, new FileLocator(__DIR__ . '/../Resources/config'));
        $loader->load('services.yaml');

        if ($features['doctrine']) {
            $loader->load('persistence.yaml');
        }

        if ($features['api']) {
            $loader->load('api.yaml');
        } else {
            $loader->load('api_disabled.yaml');
        }
    }

    /**
     * Resolves the optional features: an explicit value wins, otherwise a feature is enabled
     * when the packages it needs are installed.
     *
     * @param array<array<string, mixed>> $configs
     *
     * @return array{doctrine: bool, api: bool}
     */
    private function resolveFeatures(array $configs): array
    {
        /** @var array{doctrine: array{enabled: bool|null}, api: array{enabled: bool|null}} $config */
        $config = $this->processConfiguration(new Configuration(), $configs);

        $doctrine = $config['doctrine']['enabled'] ?? class_exists(DoctrineBundle::class);

        if ($doctrine && ! class_exists(DoctrineBundle::class)) {
            throw new InvalidConfigurationException('"boutdecode_etl.doctrine.enabled" requires doctrine/doctrine-bundle. Run "composer require doctrine/doctrine-bundle doctrine/orm".');
        }

        $api = $config['api']['enabled'] ?? ($doctrine && class_exists(ApiPlatformBundle::class));

        if ($api && ! $doctrine) {
            throw new InvalidConfigurationException('"boutdecode_etl.api.enabled" requires the Doctrine persistence ("boutdecode_etl.doctrine.enabled").');
        }

        if ($api && ! class_exists(ApiPlatformBundle::class)) {
            throw new InvalidConfigurationException('"boutdecode_etl.api.enabled" requires api-platform/symfony. Run "composer require api-platform/symfony api-platform/doctrine-orm".');
        }

        return [
            'doctrine' => $doctrine,
            'api' => $api,
        ];
    }
}
