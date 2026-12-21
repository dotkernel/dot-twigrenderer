<?php

declare(strict_types=1);

namespace Dot\Twig\Factory;

use Dot\Twig\Extension\DateExtension;
use Psr\Container\ContainerInterface;

class DateExtensionFactory
{
    public function __invoke(ContainerInterface $container): DateExtension
    {
        return new DateExtension();
    }
}
