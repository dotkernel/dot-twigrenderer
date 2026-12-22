<?php

declare(strict_types=1);

namespace DotTest\Twig\Factory;

use Dot\Authorization\AuthorizationInterface;
use Dot\Twig\Extension\AuthorizationExtension;
use Dot\Twig\Factory\AuthorizationExtensionFactory;
use DotTest\Twig\Fixture\InMemoryContainer;
use Exception;
use PHPUnit\Framework\TestCase;
use stdClass;

use function sprintf;

class AuthorizationExtensionFactoryTest extends TestCase
{
    public function testWillNotInstantiateWithoutDependency(): void
    {
        $this->expectException(Exception::class);
        $this->expectExceptionMessage(sprintf('Unable to find %s', AuthorizationInterface::class));

        (new AuthorizationExtensionFactory())(new InMemoryContainer());
    }

    public function testWillNotInstantiateWithWrongDependencyType(): void
    {
        $container = new InMemoryContainer([
            AuthorizationInterface::class => new stdClass(),
        ]);

        $this->expectException(Exception::class);
        $this->expectExceptionMessage(sprintf('Unable to find %s', AuthorizationInterface::class));

        (new AuthorizationExtensionFactory())($container);
    }

    public function testWillInstantiateWithDependency(): void
    {
        $container = new InMemoryContainer([
            AuthorizationInterface::class => $this->createStub(AuthorizationInterface::class),
        ]);

        $extension = (new AuthorizationExtensionFactory())($container);

        $this->assertSame(AuthorizationExtension::class, $extension::class);
    }
}
