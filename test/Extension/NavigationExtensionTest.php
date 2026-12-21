<?php

declare(strict_types=1);

namespace DotTest\Twig\Extension;

use Dot\Navigation\NavigationContainer;
use Dot\Navigation\Page;
use Dot\Navigation\View\RendererInterface;
use Dot\Twig\Extension\NavigationExtension;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\TestCase;
use Twig\TwigFunction;

class NavigationExtensionTest extends TestCase
{
    private NavigationExtension $extension;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        $interfaceMock   = $this->createStub(RendererInterface::class);
        $this->extension = new NavigationExtension($interfaceMock);
    }

    public function testCreate(): void
    {
        $this->assertSame(NavigationExtension::class, $this->extension::class);
    }

    public function testFunctions(): void
    {
        foreach ($this->extension->getFunctions() as $function) {
            $this->assertInstanceOf(TwigFunction::class, $function);
        }
    }

    public function testHtmlAttributes(): void
    {
        $page = new Page();
        $this->assertIsString($this->extension->htmlAttributes($page));
    }

    public function testRenderMenu(): void
    {
        $container = new NavigationContainer();
        $renderer  = $this->createMock(RendererInterface::class);
        $renderer->expects($this->once())
            ->method('render')
            ->with($container, 'navigation::menu')
            ->willReturn('<nav></nav>');

        $extension = new NavigationExtension($renderer);

        $this->assertSame('<nav></nav>', $extension->renderMenu($container, 'navigation::menu'));
    }

    public function testRenderMenuPartial(): void
    {
        $this->assertIsString($this->extension->renderMenuPartial(new NavigationContainer(), 'partial'));
    }
}
