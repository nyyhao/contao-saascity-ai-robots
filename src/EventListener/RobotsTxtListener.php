<?php

declare(strict_types=1);

namespace SaaSCity\ContaoAiRobotsBundle\EventListener;

use Contao\CoreBundle\Event\RobotsTxtEvent;
use SaaSCity\ContaoAiRobotsBundle\Service\AiRobotsPolicyBuilder;
use webignition\RobotsTxt\File\Parser;

/**
 * Hooks into Contao's contao.robots_txt event to append structured AI crawler rules.
 */
final class RobotsTxtListener
{
    /**
     * @param list<string> $disallowPaths
     * @param array<string, string> $overrides
     */
    public function __construct(
        private readonly AiRobotsPolicyBuilder $policyBuilder,
        private readonly bool $enabled = true,
        private readonly string $preset = AiRobotsPolicyBuilder::PRESET_ALLOW_SEARCH_BLOCK_TRAINING,
        private readonly array $disallowPaths = ['/contao/', '/_contao/'],
        private readonly array $overrides = []
    ) {
    }

    public function __invoke(RobotsTxtEvent $event): void
    {
        if (!$this->enabled) {
            return;
        }

        $file = $event->getFile();
        $missingBlocks = $this->policyBuilder->buildMissingBlocks(
            (string) $file,
            $this->preset,
            $this->disallowPaths,
            $this->overrides
        );

        if ($missingBlocks === '') {
            return;
        }

        $parser = new Parser();
        $parser->setSource($missingBlocks);
        $parsedFile = $parser->getFile();

        foreach ($parsedFile->getRecords() as $record) {
            $file->addRecord($record);
        }
    }
}
