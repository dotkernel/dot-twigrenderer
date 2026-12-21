<?php

declare(strict_types=1);

namespace Dot\Twig\Factory;

use Dot\Twig\Extension\TranslationExtension;
use Psr\Container\ContainerInterface;

class TranslationExtensionFactory
{
    public function __invoke(ContainerInterface $container): TranslationExtension
    {
        return new TranslationExtension();
    }
}
