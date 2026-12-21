<?php

declare(strict_types=1);

namespace Dot\Twig\Factory;

use Dot\Twig\Extension\FormElementsExtension;
use Psr\Container\ContainerInterface;

class FormElementsExtensionFactory
{
    public function __invoke(ContainerInterface $container): FormElementsExtension
    {
        return new FormElementsExtension();
    }
}
