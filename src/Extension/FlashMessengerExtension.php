<?php

declare(strict_types=1);

namespace Dot\Twig\Extension;

use Dot\FlashMessenger\FlashMessengerInterface;
use Dot\FlashMessenger\View\RendererInterface;
use InvalidArgumentException;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

class FlashMessengerExtension extends AbstractExtension
{
    protected RendererInterface $renderer;

    public function __construct(RendererInterface $renderer)
    {
        $this->renderer = $renderer;
    }

    /**
     * @return list<TwigFunction>
     */
    public function getFunctions(): array
    {
        return [
            new TwigFunction(
                'messages',
                [$this, 'renderMessages'],
                ['is_safe' => ['html']]
            ),
            new TwigFunction(
                'messagesPartial',
                [$this, 'renderMessagesPartial'],
                ['is_safe' => ['html']]
            ),
        ];
    }

    public function renderMessages(
        ?string $type = null,
        string $channel = FlashMessengerInterface::DEFAULT_CHANNEL
    ): string {
        return $this->renderer->render($type, $channel);
    }

    /**
     * @param array<non-empty-string, mixed> $params
     * @throws InvalidArgumentException When the partial name is empty.
     */
    public function renderMessagesPartial(
        string $partial,
        array $params = [],
        ?string $type = null,
        string $channel = FlashMessengerInterface::DEFAULT_CHANNEL
    ): string {
        if ($partial === '') {
            throw new InvalidArgumentException('The partial name must not be empty');
        }

        return $this->renderer->renderPartial($partial, $params, $type, $channel);
    }
}
