<?php

declare(strict_types=1);

namespace DotTest\Twig\Factory;

use Dot\Twig\Extension\DateExtension;
use Dot\Twig\Extension\FormElementsExtension;
use Dot\Twig\Extension\TranslationExtension;
use Dot\Twig\Factory\DateExtensionFactory;
use Dot\Twig\Factory\FormElementsExtensionFactory;
use Dot\Twig\Factory\TranslationExtensionFactory;
use DotTest\Twig\Fixture\InMemoryContainer;
use PHPUnit\Framework\TestCase;

class NoDependencyExtensionFactoryTest extends TestCase
{
    public function testFormElementsExtensionFactory(): void
    {
        $extension = (new FormElementsExtensionFactory())(new InMemoryContainer());

        $this->assertSame(FormElementsExtension::class, $extension::class);
    }

    public function testDateExtensionFactory(): void
    {
        $extension = (new DateExtensionFactory())(new InMemoryContainer());

        $this->assertSame(DateExtension::class, $extension::class);
    }

    public function testTranslationExtensionFactory(): void
    {
        $extension = (new TranslationExtensionFactory())(new InMemoryContainer());

        $this->assertSame(TranslationExtension::class, $extension::class);
    }
}
