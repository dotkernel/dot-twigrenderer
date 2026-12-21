<?php

declare(strict_types=1);

namespace Dot\Twig;

use Dot\Authorization\AuthorizationInterface;
use Dot\FlashMessenger\View\RendererInterface as FlashMessengerRendererInterface;
use Dot\Navigation\View\RendererInterface as NavigationRendererInterface;
use Dot\Twig\Extension\AuthenticationExtension;
use Dot\Twig\Extension\AuthorizationExtension;
use Dot\Twig\Extension\FlashMessengerExtension;
use Dot\Twig\Extension\FormElementsExtension;
use Dot\Twig\Extension\NavigationExtension;
use Laminas\Authentication\AuthenticationServiceInterface;
use Laminas\Form\Form;
use Laminas\View\HelperPluginManager;
use Laminas\View\Renderer\PhpRenderer;
use Psr\Container\ContainerInterface;
use Twig\Environment;
use Twig\TwigFunction;

use function class_exists;

class TwigEnvironmentDelegator
{
    /**
     * Adds the Laminas view helpers and the Dotkernel extensions to the Twig environment.
     *
     * @param callable(): Environment $callback
     * @param array<string, mixed>|null $options
     */
    public function __invoke(
        ContainerInterface $container,
        string $name,
        callable $callback,
        ?array $options = null
    ): Environment {
        $environment = $callback();

        // An undefined Twig function calls the Laminas view helper with the same name.
        /** @var HelperPluginManager $viewHelperManager */
        $viewHelperManager = $container->get('ViewHelperManager');
        $phpRenderer       = new PhpRenderer();
        $phpRenderer->setHelperPluginManager($viewHelperManager);
        $environment->registerUndefinedFunctionCallback(
            static function (string $name) use ($viewHelperManager, $phpRenderer): TwigFunction|false {
                if (! $viewHelperManager->has($name)) {
                    return false;
                }

                $callable = [$phpRenderer->plugin($name), '__invoke'];
                $options  = ['is_safe' => ['html']];
                return new TwigFunction($name, $callable, $options);
            }
        );

        // Add each extension only when the container has its dependency.
        if ($container->has(AuthenticationServiceInterface::class)) {
            $environment->addExtension($container->get(AuthenticationExtension::class));
        }

        if ($container->has(AuthorizationInterface::class)) {
            $environment->addExtension($container->get(AuthorizationExtension::class));
        }

        if ($container->has(NavigationRendererInterface::class)) {
            $environment->addExtension($container->get(NavigationExtension::class));
        }

        if ($container->has(FlashMessengerRendererInterface::class)) {
            $environment->addExtension($container->get(FlashMessengerExtension::class));
        }

        // laminas-form is a requirement now. The check stays, so that the requirement can become optional.
        if (class_exists(Form::class)) {
            $environment->addExtension($container->get(FormElementsExtension::class));
        }

        return $environment;
    }
}
