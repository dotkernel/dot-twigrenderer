<?php

declare(strict_types=1);

namespace DotTest\Twig;

use Dot\Twig\ConfigProvider;
use Dot\Twig\Extension\AuthenticationExtension;
use Dot\Twig\Extension\AuthorizationExtension;
use Dot\Twig\Extension\DateExtension;
use Dot\Twig\Extension\FlashMessengerExtension;
use Dot\Twig\Extension\FormElementsExtension;
use Dot\Twig\Extension\NavigationExtension;
use Dot\Twig\Extension\TranslationExtension;
use Dot\Twig\TwigEnvironmentDelegator;
use Laminas\Authentication\AuthenticationServiceInterface;
use Laminas\View\HelperPluginManager;
use PHPUnit\Framework\TestCase;
use Twig\Environment;

use function array_keys;
use function class_exists;

class ConfigProviderTest extends TestCase
{
    /** @var array<string, mixed> */
    private array $config;

    protected function setUp(): void
    {
        $this->config = (new ConfigProvider())();
    }

    public function testHasDependenciesAndViewHelpers(): void
    {
        $this->assertSame(['dependencies', 'view_helpers'], array_keys($this->config));
        $this->assertSame([], $this->config['view_helpers']);
    }

    public function testDependencyKeys(): void
    {
        $dependencies = (new ConfigProvider())->getDependencyConfig();

        $this->assertSame(['factories', 'delegators', 'aliases'], array_keys($dependencies));
        $this->assertArrayNotHasKey('lazy_services', $dependencies);
    }

    public function testFactories(): void
    {
        $factories = (new ConfigProvider())->getDependencyConfig()['factories'];

        foreach (
            [
                HelperPluginManager::class,
                AuthenticationExtension::class,
                AuthorizationExtension::class,
                DateExtension::class,
                FlashMessengerExtension::class,
                FormElementsExtension::class,
                NavigationExtension::class,
                TranslationExtension::class,
            ] as $service
        ) {
            $this->assertArrayHasKey($service, $factories);
            $this->assertTrue(class_exists($factories[$service]), $factories[$service]);
        }
        $this->assertCount(8, $factories);
    }

    public function testDelegators(): void
    {
        $delegators = (new ConfigProvider())->getDependencyConfig()['delegators'];

        $this->assertSame([Environment::class => [TwigEnvironmentDelegator::class]], $delegators);
    }

    public function testAliases(): void
    {
        $aliases = (new ConfigProvider())->getDependencyConfig()['aliases'];

        $this->assertSame(['ViewHelperManager' => HelperPluginManager::class], $aliases);
        $this->assertArrayNotHasKey(AuthenticationServiceInterface::class, $aliases);
    }
}
