<?php

declare(strict_types=1);

namespace Dot\Twig;

use Dot\Twig\Extension\AuthenticationExtension;
use Dot\Twig\Extension\AuthorizationExtension;
use Dot\Twig\Extension\DateExtension;
use Dot\Twig\Extension\FlashMessengerExtension;
use Dot\Twig\Extension\FormElementsExtension;
use Dot\Twig\Extension\NavigationExtension;
use Dot\Twig\Extension\TranslationExtension;
use Dot\Twig\Factory\AuthenticationExtensionFactory;
use Dot\Twig\Factory\AuthorizationExtensionFactory;
use Dot\Twig\Factory\DateExtensionFactory;
use Dot\Twig\Factory\FlashMessengerExtensionFactory;
use Dot\Twig\Factory\FormElementsExtensionFactory;
use Dot\Twig\Factory\NavigationExtensionFactory;
use Dot\Twig\Factory\TranslationExtensionFactory;
use Dot\Twig\Laminas\View\HelperPluginManagerFactory;
use Laminas\View\HelperPluginManager;
use Twig\Environment;

/**
 * @phpstan-type DependencyConfig array{
 *     factories: array<class-string, class-string>,
 *     delegators: array<class-string, list<class-string>>,
 *     aliases: array<string, class-string>,
 * }
 */
class ConfigProvider
{
    /**
     * @return array{dependencies: DependencyConfig, view_helpers: array<string, mixed>}
     */
    public function __invoke(): array
    {
        return [
            'dependencies' => $this->getDependencyConfig(),
            'view_helpers' => [],
        ];
    }

    /**
     * @return DependencyConfig
     */
    public function getDependencyConfig(): array
    {
        return [
            'factories'  => [
                HelperPluginManager::class     => HelperPluginManagerFactory::class,
                AuthenticationExtension::class => AuthenticationExtensionFactory::class,
                AuthorizationExtension::class  => AuthorizationExtensionFactory::class,
                DateExtension::class           => DateExtensionFactory::class,
                FlashMessengerExtension::class => FlashMessengerExtensionFactory::class,
                FormElementsExtension::class   => FormElementsExtensionFactory::class,
                NavigationExtension::class     => NavigationExtensionFactory::class,
                TranslationExtension::class    => TranslationExtensionFactory::class,
            ],
            'delegators' => [
                Environment::class => [
                    TwigEnvironmentDelegator::class,
                ],
            ],
            'aliases'    => [
                'ViewHelperManager' => HelperPluginManager::class,
            ],
        ];
    }
}
