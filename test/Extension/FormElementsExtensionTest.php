<?php

declare(strict_types=1);

namespace DotTest\Twig\Extension;

use Dot\Twig\Extension\FormElementsExtension;
use Laminas\Form\Element\Checkbox;
use Laminas\Form\Element\Text;
use Laminas\Form\Fieldset;
use Laminas\Form\Form;
use PHPUnit\Framework\TestCase;
use Twig\Environment;
use Twig\Loader\ArrayLoader;
use Twig\TwigTest;

use function array_map;

class FormElementsExtensionTest extends TestCase
{
    public function testTestNames(): void
    {
        $names = array_map(
            static fn (TwigTest $test): string => $test->getName(),
            (new FormElementsExtension())->getTests()
        );

        $this->assertCount(32, $names);
        $this->assertContains('Text', $names);
        $this->assertContains('Fieldset', $names);
        $this->assertContains('Week', $names);
    }

    public function testElementTests(): void
    {
        $twig = new Environment(new ArrayLoader([
            'test' => '{{ element is Text ? "text" : "other" }}'
                . '|{{ element is Checkbox ? "checkbox" : "other" }}'
                . '|{{ element is Fieldset ? "fieldset" : "other" }}',
        ]));
        $twig->addExtension(new FormElementsExtension());

        $this->assertSame('text|other|other', $twig->render('test', ['element' => new Text('name')]));
        $this->assertSame('other|checkbox|other', $twig->render('test', ['element' => new Checkbox('agree')]));
        $this->assertSame('other|other|fieldset', $twig->render('test', ['element' => new Form('form')]));
        $this->assertSame('other|other|fieldset', $twig->render('test', ['element' => new Fieldset('group')]));
    }
}
