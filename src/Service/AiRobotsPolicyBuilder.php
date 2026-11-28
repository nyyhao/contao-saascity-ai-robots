<?php

declare(strict_types=1);

namespace SaaSCity\ContaoAiRobotsBundle\Service;

/**
 * Builds RFC 9309 robots.txt directive blocks for AI search & training crawlers.
 *
 * Interactive generator: https://saascity.io/free-tools/robots-txt-generator
 */
final class AiRobotsPolicyBuilder
{
    public const PRESET_ALLOW_SEARCH_BLOCK_TRAINING = 'allow-search-block-training';
    public const PRESET_ALLOW_ALL = 'allow-all';
    public const PRESET_BLOCK_ALL = 'block-all';

    /** @var list<string> */
    public const SEARCH_CRAWLERS = [
        'OAI-SearchBot',
        'ChatGPT-User',
        'PerplexityBot',
    ];

    /** @var list<string> */
    public const TRAINING_CRAWLERS = [
        'GPTBot',
        'ClaudeBot',
        'Google-Extended',
        'CCBot',
        'Applebot-Extended',
        'Bytespider',
    ];

    /**
     * Build a list of missing AI crawler directive blocks as raw robots.txt text.
     *
     * @param list<string> $disallowPaths
     * @param array<string, string> $overrides
     */
    public function buildMissingBlocks(
        string $existingRobotsTxt,
        string $preset = self::PRESET_ALLOW_SEARCH_BLOCK_TRAINING,
        array $disallowPaths = ['/contao/', '/_contao/'],
        array $overrides = []
    ): string {
        $declared = $this->extractDeclaredAgents($existingRobotsTxt);
        $agents = array_values(array_unique(array_merge(
            self::SEARCH_CRAWLERS,
            self::TRAINING_CRAWLERS,
            array_keys($overrides)
        )));

        $blocks = [];
        foreach ($agents as $agent) {
            $agent = trim((string) $agent);
            if ($agent === '' || in_array(strtolower($agent), $declared, true)) {
                continue;
            }

            $action = $overrides[$agent] ?? $this->defaultActionFor($agent, $preset);
            $lines = ['User-agent: ' . $agent];

            if ($action === 'block') {
                $lines[] = 'Disallow: /';
            } else {
                $lines[] = 'Allow: /';
                foreach ($disallowPaths as $path) {
                    $trimmedPath = trim($path);
                    if ($trimmedPath !== '') {
                        $lines[] = 'Disallow: ' . (str_starts_with($trimmedPath, '/') ? $trimmedPath : '/' . $trimmedPath);
                    }
                }
            }

            $blocks[] = implode("\n", $lines);
        }

        return implode("\n\n", $blocks);
    }

    private function defaultActionFor(string $agent, string $preset): string
    {
        return match ($preset) {
            self::PRESET_ALLOW_ALL => 'allow',
            self::PRESET_BLOCK_ALL => 'block',
            default => in_array($agent, self::SEARCH_CRAWLERS, true) ? 'allow' : 'block',
        };
    }

    /**
     * @return list<string>
     */
    private function extractDeclaredAgents(string $robotsTxt): array
    {
        $agents = [];
        foreach (preg_split('/\R/', $robotsTxt) ?: [] as $line) {
            $trimmed = trim($line);
            if (stripos($trimmed, 'User-agent:') === 0) {
                $name = strtolower(trim(substr($trimmed, strlen('User-agent:'))));
                if ($name !== '') {
                    $agents[] = $name;
                }
            }
        }

        return array_values(array_unique($agents));
    }
}
