<?php

declare(strict_types=1);

namespace DotTest\Twig\Extension;

use Dot\Twig\Extension\Translation\TransTokenParser;
use Dot\Twig\Extension\TranslationExtension;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\RequiresPhpExtension;
use PHPUnit\Framework\TestCase;
use Twig\Environment;
use Twig\Error\SyntaxError;
use Twig\Loader\ArrayLoader;
use Twig\Source;
use Twig\TwigFilter;

use function array_map;

/**
 * Without a bound text domain, gettext() and ngettext() return the original text.
 * These tests use that behaviour to check the compiled code.
 */
#[RequiresPhpExtension('gettext')]
class TranslationExtensionTest extends TestCase
{
    public function testTokenParsers(): void
    {
        $parsers = (new TranslationExtension())->getTokenParsers();

        $this->assertCount(1, $parsers);
        $this->assertSame(TransTokenParser::class, $parsers[0]::class);
        $this->assertSame('trans', $parsers[0]->getTag());
    }

    public function testFilterNames(): void
    {
        $names = array_map(
            static fn (TwigFilter $filter): string => $filter->getName(),
            (new TranslationExtension())->getFilters()
        );

        $this->assertSame(['trans'], $names);
    }

    /**
     * @return iterable<string, array{string, int, string}>
     */
    public static function templateProvider(): iterable
    {
        yield 'text' => ['{% trans %}Hello world{% endtrans %}', 1, 'Hello world'];
        yield 'text with variable' => ['{% trans %}Hello {{ name }}{% endtrans %}', 1, 'Hello Ana'];
        yield 'string expression' => ['{% trans "Hello" %}', 1, 'Hello'];
        yield 'variable expression' => ['{% trans name %}', 1, 'Ana'];
        yield 'filter' => ['{{ "Hello"|trans }}', 1, 'Hello'];
        yield 'notes' => ['{% trans %}Hi{% notes %}A greeting{% endtrans %}', 1, 'Hi'];
        yield 'notes with line break' => ["{% trans %}Hi{% notes %}A\ngreeting{% endtrans %}", 1, 'Hi'];
        yield 'notes with closing tag' => ['{% trans %}Hi{% notes %}see ?> here{% endtrans %}', 1, 'Hi'];

        $plural = '{% trans %}One apple{% plural n %}{{ count }} apples{% endtrans %}';
        yield 'plural, singular form' => [$plural, 1, 'One apple'];
        yield 'plural, plural form' => [$plural, 3, '3 apples'];
        yield 'plural, negative count' => [$plural, -3, '3 apples'];

        $pluralWithVariable = '{% trans %}One {{ name }}{% plural n %}{{ count }} {{ name }}s{% endtrans %}';
        yield 'plural with variable, singular form' => [$pluralWithVariable, 1, 'One Ana'];
        yield 'plural with variable, plural form' => [$pluralWithVariable, 3, '3 Anas'];

        $pluralWithNotes = '{% trans %}One{% plural n %}Many{% notes %}A note{% endtrans %}';
        yield 'plural with notes, singular form' => [$pluralWithNotes, 1, 'One'];
        yield 'plural with notes, plural form' => [$pluralWithNotes, 3, 'Many'];
    }

    #[DataProvider('templateProvider')]
    public function testRender(string $template, int $count, string $expected): void
    {
        $output = $this->createEnvironment($template)->render('test', ['name' => 'Ana', 'n' => $count]);

        $this->assertSame($expected, $output);
    }

    public function testCompiledCodeUsesYieldAndKeepsNotes(): void
    {
        $twig   = $this->createEnvironment('');
        $source = new Source('{% trans %}Hi{% notes %}see ?> here{% endtrans %}', 'test');
        $code   = $twig->compileSource($source);

        $this->assertStringContainsString('// notes: see ? > here', $code);
        $this->assertStringContainsString('yield gettext("Hi");', $code);
        $this->assertStringNotContainsString('echo gettext', $code);
    }

    public function testFilteredVariableIsRejected(): void
    {
        $this->expectException(SyntaxError::class);
        $this->expectExceptionMessage('can only contain references to simple variables');

        $this->createEnvironment('{% trans %}Hi {{ name|upper }}{% endtrans %}')->render('test', ['name' => 'Ana']);
    }

    private function createEnvironment(string $template): Environment
    {
        $twig = new Environment(new ArrayLoader(['test' => $template]));
        $twig->addExtension(new TranslationExtension());

        return $twig;
    }
}
