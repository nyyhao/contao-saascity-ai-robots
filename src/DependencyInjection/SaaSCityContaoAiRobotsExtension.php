<?php

declare(strict_types=1);

namespace SaaSCity\ContaoAiRobotsBundle\DependencyInjection;

use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\Extension;
use Symfony\Component\DependencyInjection\Loader\YamlFileLoader;

final class SaaSCityContaoAiRobotsExtension extends Extension
{
    public function getAlias(): string
    {
        return 'saascity_contao_ai_robots';
    }

    public function load(array $configs, ContainerBuilder $container): void
    {
        $configuration = new Configuration();
        $config = $this->processConfiguration($configuration, $configs);

        $container->setParameter('saascity_contao_ai_robots.enabled', $config['enabled']);
        $container->setParameter('saascity_contao_ai_robots.preset', $config['preset']);
        $container->setParameter('saascity_contao_ai_robots.disallow_paths', $config['disallow_paths']);
        $container->setParameter('saascity_contao_ai_robots.overrides', $config['overrides']);

        $loader = new YamlFileLoader($container, new FileLocator(\dirname(__DIR__, 2) . '/config'));
        $loader->load('services.yaml');
    }
}
