<?php

declare(strict_types=1);

namespace SaaSCity\ContaoAiRobotsBundle\DependencyInjection;

use SaaSCity\ContaoAiRobotsBundle\Service\AiRobotsPolicyBuilder;
use Symfony\Component\Config\Definition\Builder\TreeBuilder;
use Symfony\Component\Config\Definition\ConfigurationInterface;

final class Configuration implements ConfigurationInterface
{
    public function getConfigTreeBuilder(): TreeBuilder
    {
        $treeBuilder = new TreeBuilder('saascity_contao_ai_robots');
        $rootNode = $treeBuilder->getRootNode();

        $rootNode
            ->children()
                ->booleanNode('enabled')
                    ->defaultTrue()
                ->end()
                ->enumNode('preset')
                    ->values([
                        AiRobotsPolicyBuilder::PRESET_ALLOW_SEARCH_BLOCK_TRAINING,
                        AiRobotsPolicyBuilder::PRESET_ALLOW_ALL,
                        AiRobotsPolicyBuilder::PRESET_BLOCK_ALL,
                    ])
                    ->defaultValue(AiRobotsPolicyBuilder::PRESET_ALLOW_SEARCH_BLOCK_TRAINING)
                ->end()
                ->arrayNode('disallow_paths')
                    ->scalarPrototype()->end()
                    ->defaultValue(['/contao/', '/_contao/'])
                ->end()
                ->arrayNode('overrides')
                    ->useAttributeAsKey('agent')
                    ->enumPrototype()
                        ->values(['allow', 'block'])
                    ->end()
                    ->defaultValue([])
                ->end()
            ->end();

        return $treeBuilder;
    }
}
