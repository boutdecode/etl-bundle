<?php

declare(strict_types=1);

namespace BoutDeCode\ETLBundle\DependencyInjection;

use Symfony\Component\Config\Definition\Builder\TreeBuilder;
use Symfony\Component\Config\Definition\ConfigurationInterface;

final class Configuration implements ConfigurationInterface
{
    public function getConfigTreeBuilder(): TreeBuilder
    {
        $treeBuilder = new TreeBuilder('boutdecode_etl');
        $rootNode = $treeBuilder->getRootNode();

        $rootNode
            ->children()
            ->arrayNode('doctrine')
            ->addDefaultsIfNotSet()
            ->children()
            ->booleanNode('enabled')
            ->defaultNull()
            ->info('Register the Doctrine ORM persistence. Defaults to true when DoctrineBundle is installed.')
            ->end()
            ->end()
            ->end()
            ->arrayNode('api')
            ->addDefaultsIfNotSet()
            ->children()
            ->booleanNode('enabled')
            ->defaultNull()
            ->info('Expose the entities as API Platform resources. Defaults to true when API Platform and the Doctrine persistence are available.')
            ->end()
            ->end()
            ->end()
            ->end();

        return $treeBuilder;
    }
}
