<?php

declare(strict_types=1);

namespace DotTest\Twig\Fixture;

use Mezzio\Template\TemplateRendererInterface;

use function array_keys;
use function implode;
use function is_array;
use function sprintf;

/**
 * Records each render call and returns a short text that names the template and the parameter keys.
 */
final class RecordingTemplateRenderer implements TemplateRendererInterface
{
    /** @var list<array{name: string, params: array<array-key, mixed>|object}> */
    public array $calls = [];

    public function render(string $name, array|object $params = []): string
    {
        $this->calls[] = ['name' => $name, 'params' => $params];

        return sprintf('[%s:%s]', $name, is_array($params) ? implode(',', array_keys($params)) : 'object');
    }

    public function addDefaultParam(string $templateName, string $param, mixed $value): void
    {
    }
}
