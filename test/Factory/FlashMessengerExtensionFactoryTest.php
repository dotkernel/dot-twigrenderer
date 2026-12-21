<?php

declare(strict_types=1);

namespace DotTest\Twig\Factory;

use Dot\FlashMessenger\View\RendererInterface;
use Dot\Twig\Extension\FlashMessengerExtension;
use Dot\Twig\Factory\FlashMessengerExtensionFactory;
use DotTest\Twig\Fixture\InMemoryContainer;
use Exception;
use PHPUnit\Framework\TestCase;
use stdClass;

use function sprintf;

class FlashMessengerExtensionFactoryTest extends TestCase
{
    public function testWillNotInstantiateWithoutDependency(): void
    {
        $this->expectException(Exception::class);
        $this->expectExceptionMessage(sprintf('Unable to find %s', RendererInterface::class));

        (new FlashMessengerExtensionFactory())(new InMemoryContainer());
    }

    public function testWillNotInstantiateWithWrongDependencyType(): void
    {
        $container = new InMemoryContainer([
            RendererInterface::class => new stdClass(),
        ]);

        $this->expectException(Exception::class);
        $this->expectExceptionMessage(sprintf('Unable to find %s', RendererInterface::class));

        (new FlashMessengerExtensionFactory())($container);
    }

    public function testWillInstantiateWithDependency(): void
    {
        $container = new InMemoryContainer([
            RendererInterface::class => $this->createStub(RendererInterface::class),
        ]);

        $extension = (new FlashMessengerExtensionFactory())($container);

        $this->assertSame(FlashMessengerExtension::class, $extension::class);
    }
}
