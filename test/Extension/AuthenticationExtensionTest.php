<?php

declare(strict_types=1);

namespace DotTest\Twig\Extension;

use Dot\Twig\Extension\AuthenticationExtension;
use Laminas\Authentication\AuthenticationService;
use Laminas\Authentication\Storage\NonPersistent;
use PHPUnit\Framework\TestCase;
use Twig\Environment;
use Twig\Loader\ArrayLoader;
use Twig\TwigFunction;

use function array_map;

class AuthenticationExtensionTest extends TestCase
{
    private const string TEMPLATE = '{% if hasIdentity() %}Welcome, {{ getIdentity().username }}!'
        . '{% else %}Guest{% endif %}';

    private NonPersistent $storage;
    private AuthenticationExtension $extension;

    protected function setUp(): void
    {
        $this->storage   = new NonPersistent();
        $this->extension = new AuthenticationExtension(new AuthenticationService($this->storage));
    }

    public function testFunctionNames(): void
    {
        $names = array_map(
            static fn (TwigFunction $function): string => $function->getName(),
            $this->extension->getFunctions()
        );

        $this->assertSame(['hasIdentity', 'getIdentity'], $names);
    }

    public function testWithoutIdentity(): void
    {
        $this->assertFalse($this->extension->hasIdentity());
        $this->assertNull($this->extension->getIdentity());
        $this->assertSame('Guest', $this->render());
    }

    public function testWithIdentity(): void
    {
        $this->storage->write(['username' => 'ana']);

        $this->assertTrue($this->extension->hasIdentity());
        $this->assertSame(['username' => 'ana'], $this->extension->getIdentity());
        $this->assertSame('Welcome, ana!', $this->render());
    }

    private function render(): string
    {
        $twig = new Environment(new ArrayLoader(['test' => self::TEMPLATE]));
        $twig->addExtension($this->extension);

        return $twig->render('test');
    }
}
