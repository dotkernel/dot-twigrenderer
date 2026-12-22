<?php

declare(strict_types=1);

namespace DotTest\Twig\Extension;

use Dot\Authorization\AuthorizationInterface;
use Dot\Twig\Extension\AuthorizationExtension;
use PHPUnit\Framework\TestCase;
use Twig\Environment;
use Twig\Loader\ArrayLoader;
use Twig\TwigFunction;

use function array_map;

class AuthorizationExtensionTest extends TestCase
{
    public function testFunctionNames(): void
    {
        $extension = new AuthorizationExtension($this->createStub(AuthorizationInterface::class));

        $names = array_map(
            static fn (TwigFunction $function): string => $function->getName(),
            $extension->getFunctions()
        );

        $this->assertSame(['isGranted'], $names);
    }

    public function testIsGrantedCallsAuthorization(): void
    {
        $authorization = $this->createMock(AuthorizationInterface::class);
        $authorization->expects($this->exactly(2))
            ->method('isGranted')
            ->willReturnCallback(static fn (string $permission): bool => $permission === 'admin');

        $twig = new Environment(new ArrayLoader([
            'test' => "{% if isGranted('admin') %}yes{% endif %}|{% if isGranted('other') %}yes{% else %}no{% endif %}",
        ]));
        $twig->addExtension(new AuthorizationExtension($authorization));

        $this->assertSame('yes|no', $twig->render('test'));
    }
}
