<?php

declare(strict_types=1);

namespace DotTest\Twig\Factory;

use Dot\Twig\Extension\AuthenticationExtension;
use Dot\Twig\Factory\AuthenticationExtensionFactory;
use DotTest\Twig\Fixture\InMemoryContainer;
use Exception;
use Laminas\Authentication\AuthenticationService;
use Laminas\Authentication\AuthenticationServiceInterface;
use Laminas\Authentication\Storage\NonPersistent;
use PHPUnit\Framework\TestCase;
use stdClass;

use function sprintf;

class AuthenticationExtensionFactoryTest extends TestCase
{
    public function testWillNotInstantiateWithoutDependency(): void
    {
        $this->expectException(Exception::class);
        $this->expectExceptionMessage(sprintf('Unable to find %s', AuthenticationServiceInterface::class));

        (new AuthenticationExtensionFactory())(new InMemoryContainer());
    }

    public function testWillNotInstantiateWithWrongDependencyType(): void
    {
        $container = new InMemoryContainer([
            AuthenticationServiceInterface::class => new stdClass(),
        ]);

        $this->expectException(Exception::class);
        $this->expectExceptionMessage(sprintf('Unable to find %s', AuthenticationServiceInterface::class));

        (new AuthenticationExtensionFactory())($container);
    }

    public function testWillInstantiateWithDependency(): void
    {
        $container = new InMemoryContainer([
            AuthenticationServiceInterface::class => new AuthenticationService(new NonPersistent()),
        ]);

        $extension = (new AuthenticationExtensionFactory())($container);

        $this->assertSame(AuthenticationExtension::class, $extension::class);
    }
}
