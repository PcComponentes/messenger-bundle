<?php
declare(strict_types=1);

namespace PcComponentes\SymfonyMessengerBundle\DependencyInjection;

use Symfony\Component\Config\Definition\Builder\TreeBuilder;
use Symfony\Component\Config\Definition\ConfigurationInterface;

final class Configuration implements ConfigurationInterface
{
    public function getConfigTreeBuilder(): TreeBuilder
    {
        $treeBuilder = new TreeBuilder('symfony_messenger');
        // phpcs:ignore SlevomatCodingStandard.PHP.RequireExplicitAssertion -- Symfony 6.4 does not infer the array root type.
        /** @var \Symfony\Component\Config\Definition\Builder\ArrayNodeDefinition $root */
        $root = $treeBuilder->getRootNode();
        $aggregate = $root->children()->arrayNode('aggregate_message')->addDefaultsIfNotSet();
        $occurredOn = $aggregate->children()->arrayNode('occurred_on')->addDefaultsIfNotSet();
        $occurredOn->children()->enumNode('format')->values(['U', 'U.v', 'U.u'])->defaultValue('U');

        return $treeBuilder;
    }
}
