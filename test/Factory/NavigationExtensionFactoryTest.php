<?php

declare(strict_types=1);

namespace DotTest\Twig\Factory;

use Dot\Navigation\View\RendererInterface;
use Dot\Twig\Extension\NavigationExtension;
use Dot\Twig\Factory\NavigationExtensionFactory;
use DotTest\Twig\Fixture\InMemoryContainer;
use Exception;
use PHPUnit\Framework\TestCase;
use stdClass;

use function sprintf;

class NavigationExtensionFactoryTest extends TestCase
{
    public function testWillNotInstantiateWithoutDependency(): void
    {
        $this->expectException(Exception::class);
        $this->expectExceptionMessage(sprintf('Unable to find %s', RendererInterface::class));

        (new NavigationExtensionFactory())(new InMemoryContainer());
    }

    public function testWillNotInstantiateWithWrongDependencyType(): void
    {
        $container = new InMemoryContainer([
            RendererInterface::class => new stdClass(),
        ]);

        $this->expectException(Exception::class);
        $this->expectExceptionMessage(sprintf('Unable to find %s', RendererInterface::class));

        (new NavigationExtensionFactory())($container);
    }

    public function testWillInstantiateWithDependency(): void
    {
        $container = new InMemoryContainer([
            RendererInterface::class => $this->createStub(RendererInterface::class),
        ]);

        $extension = (new NavigationExtensionFactory())($container);

        $this->assertSame(NavigationExtension::class, $extension::class);
    }
}
