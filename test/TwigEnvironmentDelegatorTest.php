<?php

declare(strict_types=1);

namespace DotTest\Twig;

use Dot\Authorization\AuthorizationInterface;
use Dot\FlashMessenger\View\RendererInterface as FlashMessengerRendererInterface;
use Dot\Navigation\View\RendererInterface as NavigationRendererInterface;
use Dot\Twig\ConfigProvider;
use Dot\Twig\Extension\AuthenticationExtension;
use Dot\Twig\Extension\AuthorizationExtension;
use Dot\Twig\Extension\FlashMessengerExtension;
use Dot\Twig\Extension\FormElementsExtension;
use Dot\Twig\Extension\NavigationExtension;
use Dot\Twig\TwigEnvironmentDelegator;
use DotTest\Twig\Fixture\InMemoryContainer;
use Laminas\Authentication\AuthenticationService;
use Laminas\Authentication\AuthenticationServiceInterface;
use Laminas\Authentication\Storage\NonPersistent;
use PHPUnit\Framework\TestCase;
use Psr\Container\ContainerInterface;
use Twig\Environment;
use Twig\Error\SyntaxError;
use Twig\Loader\ArrayLoader;

class TwigEnvironmentDelegatorTest extends TestCase
{
    public function testAddsOnlyExtensionsWithoutMissingDependencies(): void
    {
        $environment = $this->delegate($this->createContainer(), '');

        $this->assertTrue($environment->hasExtension(FormElementsExtension::class));
        $this->assertFalse($environment->hasExtension(AuthenticationExtension::class));
        $this->assertFalse($environment->hasExtension(AuthorizationExtension::class));
        $this->assertFalse($environment->hasExtension(NavigationExtension::class));
        $this->assertFalse($environment->hasExtension(FlashMessengerExtension::class));
    }

    public function testAddsExtensionsWhenDependenciesExist(): void
    {
        $container = $this->createContainer();
        $container->set(AuthenticationServiceInterface::class, new AuthenticationService(new NonPersistent()));
        $container->set(AuthorizationInterface::class, $this->createStub(AuthorizationInterface::class));
        $container->set(NavigationRendererInterface::class, $this->createStub(NavigationRendererInterface::class));
        $container->set(
            FlashMessengerRendererInterface::class,
            $this->createStub(FlashMessengerRendererInterface::class)
        );

        $environment = $this->delegate($container, '');

        $this->assertTrue($environment->hasExtension(FormElementsExtension::class));
        $this->assertTrue($environment->hasExtension(AuthenticationExtension::class));
        $this->assertTrue($environment->hasExtension(AuthorizationExtension::class));
        $this->assertTrue($environment->hasExtension(NavigationExtension::class));
        $this->assertTrue($environment->hasExtension(FlashMessengerExtension::class));
    }

    public function testReturnsTheEnvironmentFromTheCallback(): void
    {
        $original    = new Environment(new ArrayLoader([]));
        $environment = (new TwigEnvironmentDelegator())(
            $this->createContainer(),
            Environment::class,
            static fn (): Environment => $original
        );

        $this->assertSame($original, $environment);
    }

    public function testUndefinedFunctionCallsViewHelper(): void
    {
        $environment = $this->delegate($this->createContainer(), "{{ escapeHtml('<b>x</b>') }}");

        $this->assertSame('&lt;b&gt;x&lt;/b&gt;', $environment->render('test'));
    }

    public function testUnknownFunctionStaysUndefined(): void
    {
        $environment = $this->delegate($this->createContainer(), '{{ notAViewHelper() }}');

        $this->expectException(SyntaxError::class);
        $this->expectExceptionMessage('Unknown "notAViewHelper" function');

        $environment->render('test');
    }

    /**
     * Returns a container with the services that this package registers, and its configuration.
     */
    private function createContainer(): InMemoryContainer
    {
        $config       = (new ConfigProvider())();
        $dependencies = $config['dependencies'];
        $container    = new InMemoryContainer(['config' => $config]);

        foreach ($dependencies['factories'] as $service => $factory) {
            $container->set(
                $service,
                static function (ContainerInterface $container) use ($factory, $service): mixed {
                    $instance = new $factory();
                    self::assertIsCallable($instance);

                    return $instance($container, $service);
                }
            );
        }
        foreach ($dependencies['aliases'] as $alias => $service) {
            $container->set($alias, static fn (ContainerInterface $container): mixed => $container->get($service));
        }

        return $container;
    }

    private function delegate(ContainerInterface $container, string $template): Environment
    {
        return (new TwigEnvironmentDelegator())(
            $container,
            Environment::class,
            static fn (): Environment => new Environment(new ArrayLoader(['test' => $template]))
        );
    }
}
