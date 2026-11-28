# SaaSCity AI Robots.txt Bundle for Contao

A clean **Contao CMS 4.13 / 5.x** bundle (`saascity/contao-ai-robots-bundle`) that listens to `contao.robots_txt` (`ContaoCoreEvents::ROBOTS_TXT`) and appends structured, deduplicated `robots.txt` directives for major AI crawlers (`GPTBot`, `OAI-SearchBot`, `ChatGPT-User`, `ClaudeBot`, `PerplexityBot`, `Google-Extended`, `CCBot`, `Applebot-Extended`, `Bytespider`).

Want to design and test your AI crawler ruleset visually first? Use the free [SaaSCity Robots.txt Generator](https://saascity.io/free-tools/robots-txt-generator).

## Features

- **Native Contao Manager Plugin**: auto-registers `SaaSCityContaoAiRobotsBundle` after `ContaoCoreBundle`
- **Hooks `contao.robots_txt`**: appends records cleanly via `webignition/robots-txt-file` without overwriting root-page custom instructions
- **Deduplication-aware**: skips any `User-agent` already defined in your Contao root page `robots.txt`
- **Configurable presets & per-bot overrides** in `config/config.yaml`

## Installation

```bash
composer require saascity/contao-ai-robots-bundle
```

Clear the Symfony cache:

```bash
vendor/bin/contao-console cache:clear
```

## Configuration

Optional configuration in `config/config.yaml`:

```yaml
saascity_contao_ai_robots:
    enabled: true
    # Options: allow-search-block-training | allow-all | block-all
    preset: allow-search-block-training
    disallow_paths:
        - /contao/
        - /_contao/
    overrides:
        ClaudeBot: allow
        Bytespider: block
```

## Presets

| Preset | AI Search Bots (`OAI-SearchBot`, `ChatGPT-User`, `PerplexityBot`) | AI Training Bots (`GPTBot`, `ClaudeBot`, `Google-Extended`, `CCBot`, `Applebot-Extended`, `Bytespider`) |
| --- | --- | --- |
| `allow-search-block-training` (default) | Allowed (except `disallow_paths`) | Disallowed (`/`) |
| `allow-all` | Allowed (except `disallow_paths`) | Allowed (except `disallow_paths`) |
| `block-all` | Disallowed (`/`) | Disallowed (`/`) |

## Related Free SEO & Launch Tools

- [SaaSCity](https://saascity.io) — SaaS directory, visibility, and launch tools
- [Free Robots.txt Generator](https://saascity.io/free-tools/robots-txt-generator) — Interactive builder for AI & search crawler directives
- [Domain Rating Checker](https://saascity.io/free-tools/domain-rating-checker) — Check domain authority and backlink readiness
- [SaaSCity MCP Server](https://saascity.io/mcp) — Connect AI agents directly to SaaSCity launch & SEO tools

## License

MIT License. See [LICENSE](LICENSE) for details.
