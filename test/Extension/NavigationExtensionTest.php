<?php

declare(strict_types=1);

namespace DotTest\Twig\Extension;

use Dot\Navigation\Exception\InvalidArgumentException;
use Dot\Navigation\NavigationContainer;
use Dot\Navigation\Options\NavigationOptions;
use Dot\Navigation\Page;
use Dot\Navigation\Service\NavigationInterface;
use Dot\Navigation\View\NavigationRenderer;
use Dot\Twig\Extension\NavigationExtension;
use DotTest\Twig\Fixture\RecordingTemplateRenderer;
use PHPUnit\Framework\TestCase;
use Twig\Environment;
use Twig\Error\SyntaxError;
use Twig\Loader\ArrayLoader;
use Twig\TwigFunction;

use function array_map;

class NavigationExtensionTest extends TestCase
{
    private RecordingTemplateRenderer $template;
    private NavigationContainer $container;
    private NavigationExtension $extension;

    protected function setUp(): void
    {
        $this->template  = new RecordingTemplateRenderer();
        $this->container = new NavigationContainer();
        $navigation      = $this->createStub(NavigationInterface::class);
        $navigation->method('getContainer')->willReturn($this->container);

        $this->extension = new NavigationExtension(
            new NavigationRenderer($navigation, $this->template, new NavigationOptions())
        );
    }

    public function testFunctionNames(): void
    {
        $names = array_map(
            static fn (TwigFunction $function): string => $function->getName(),
            $this->extension->getFunctions()
        );

        $this->assertSame(['navigation', 'navigationPartial', 'pageAttributes'], $names);
    }

    public function testNavigationRendersWithTemplate(): void
    {
        $output = $this->render("{{ navigation('main', 'partial::menu', {'class': 'nav'}) }}");

        $this->assertSame('[partial::menu:container,navigation,class]', $output);
        $this->assertCount(1, $this->template->calls);
        $this->assertSame('partial::menu', $this->template->calls[0]['name']);
        $this->assertIsArray($this->template->calls[0]['params']);
        $this->assertSame($this->container, $this->template->calls[0]['params']['container']);
        $this->assertSame('nav', $this->template->calls[0]['params']['class']);
    }

    public function testNavigationWithoutTemplateFails(): void
    {
        $this->expectException(SyntaxError::class);
        $this->expectExceptionMessage('Value for argument "template" is required for function "navigation"');

        $this->render("{{ navigation('main') }}");
    }

    public function testRenderMenuWithEmptyTemplateFails(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('The template name must not be empty');

        $this->extension->renderMenu('main', '');
    }

    public function testNavigationPartialRendersWithPartial(): void
    {
        $output = $this->render("{{ navigationPartial(container, 'partial::menu') }}", [
            'container' => $this->container,
        ]);

        $this->assertSame('[partial::menu:container,navigation]', $output);
    }

    public function testPageAttributes(): void
    {
        $page = new Page();
        $page->setAttributes(['class' => 'active', 'id' => 'home']);

        $output = $this->render('<a{{ pageAttributes(page) }}>', ['page' => $page]);

        $this->assertSame('<a class="active" id="home">', $output);
    }

    /**
     * @param array<string, mixed> $context
     */
    private function render(string $template, array $context = []): string
    {
        $twig = new Environment(new ArrayLoader(['test' => $template]));
        $twig->addExtension($this->extension);

        return $twig->render('test', $context);
    }
}
