<?php

declare(strict_types=1);

namespace SaaSCity\ContaoAiRobotsBundle;

use Symfony\Component\HttpKernel\Bundle\Bundle;

final class SaaSCityContaoAiRobotsBundle extends Bundle
{
    public function getPath(): string
    {
        return \dirname(__DIR__);
    }
}
