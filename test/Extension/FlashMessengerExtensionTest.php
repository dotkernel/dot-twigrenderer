<?php

declare(strict_types=1);

namespace DotTest\Twig\Extension;

use Dot\FlashMessenger\FlashMessengerInterface;
use Dot\FlashMessenger\View\RendererInterface;
use Dot\Twig\Extension\FlashMessengerExtension;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use Twig\Environment;
use Twig\Loader\ArrayLoader;
use Twig\TwigFunction;

use function array_map;

class FlashMessengerExtensionTest extends TestCase
{
    public function testFunctionNames(): void
    {
        $extension = new FlashMessengerExtension($this->createStub(RendererInterface::class));

        $names = array_map(
            static fn (TwigFunction $function): string => $function->getName(),
            $extension->getFunctions()
        );

        $this->assertSame(['messages', 'messagesPartial'], $names);
    }

    public function testMessagesCallsRenderer(): void
    {
        $renderer = $this->createMock(RendererInterface::class);
        $renderer->expects($this->once())
            ->method('render')
            ->with('error', 'admin')
            ->willReturn('<ul><li>Error</li></ul>');

        $output = $this->render($renderer, "{{ messages('error', 'admin') }}");

        $this->assertSame('<ul><li>Error</li></ul>', $output);
    }

    public function testMessagesUsesDefaults(): void
    {
        $renderer = $this->createMock(RendererInterface::class);
        $renderer->expects($this->once())
            ->method('render')
            ->with(null, FlashMessengerInterface::DEFAULT_CHANNEL)
            ->willReturn('');

        $this->assertSame('', $this->render($renderer, '{{ messages() }}'));
    }

    public function testMessagesPartialCallsRenderer(): void
    {
        $renderer = $this->createMock(RendererInterface::class);
        $renderer->expects($this->once())
            ->method('renderPartial')
            ->with('partial::messages', ['title' => 'Note'], 'info', FlashMessengerInterface::DEFAULT_CHANNEL)
            ->willReturn('<p>Note</p>');

        $output = $this->render($renderer, "{{ messagesPartial('partial::messages', {'title': 'Note'}, 'info') }}");

        $this->assertSame('<p>Note</p>', $output);
    }

    public function testMessagesPartialWithEmptyNameFails(): void
    {
        $renderer = $this->createMock(RendererInterface::class);
        $renderer->expects($this->never())->method('renderPartial');

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('The partial name must not be empty');

        (new FlashMessengerExtension($renderer))->renderMessagesPartial('');
    }

    private function render(RendererInterface $renderer, string $template): string
    {
        $twig = new Environment(new ArrayLoader(['test' => $template]));
        $twig->addExtension(new FlashMessengerExtension($renderer));

        return $twig->render('test');
    }
}
