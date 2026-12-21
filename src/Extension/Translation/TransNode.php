<?php

declare(strict_types=1);

namespace Dot\Twig\Extension\Translation;

use Twig\Attribute\YieldReady;
use Twig\Compiler;
use Twig\Node\Expression\AbstractExpression;
use Twig\Node\Expression\ConstantExpression;
use Twig\Node\Expression\FilterExpression;
use Twig\Node\Expression\Variable\ContextVariable;
use Twig\Node\Node;
use Twig\Node\PrintNode;
use Twig\Node\TextNode;

use function array_merge;
use function sprintf;
use function str_replace;
use function trim;

/**
 * Compiles the "trans" tag to a call to gettext(), or to ngettext() for the plural form.
 *
 * Variables in the text become "%name%" placeholders. The compiled code replaces them with strtr().
 */
#[YieldReady]
class TransNode extends Node
{
    public function __construct(
        Node $body,
        ?Node $plural = null,
        ?AbstractExpression $count = null,
        ?Node $notes = null,
        int $lineno = 0
    ) {
        $nodes = ['body' => $body];
        if (null !== $count) {
            $nodes['count'] = $count;
        }
        if (null !== $plural) {
            $nodes['plural'] = $plural;
        }
        if (null !== $notes) {
            $nodes['notes'] = $notes;
        }

        parent::__construct($nodes, [], $lineno);
    }

    public function compile(Compiler $compiler): void
    {
        $compiler->addDebugInfo($this);

        [$msg, $vars] = $this->compileString($this->getNode('body'));
        $plural       = $this->hasNode('plural') && $this->hasNode('count');
        $msg1         = null;
        if ($plural) {
            [$msg1, $vars1] = $this->compileString($this->getNode('plural'));
            $vars           = array_merge($vars, $vars1);
        }

        if ($this->hasNode('notes')) {
            /*
             * The notes go into a single-line PHP comment. Remove the line breaks.
             * Also split the PHP closing tag, because that tag ends a single-line comment
             * and the compiled template then becomes invalid.
             */
            $message = str_replace(
                ["\n", "\r", '?>'],
                [' ', ' ', '? >'],
                trim($this->getNode('notes')->getAttribute('data'))
            );
            $compiler->write("// notes: {$message}\n");
        }

        $compiler->write('yield ');
        if ($vars !== []) {
            $compiler->raw('strtr(');
        }
        $compiler->raw($plural ? 'ngettext(' : 'gettext(')->subcompile($msg);
        if ($plural && $msg1 !== null) {
            $compiler->raw(', ')->subcompile($msg1)->raw(', abs(')->subcompile($this->getNode('count'))->raw(')');
        }
        $compiler->raw(')');

        if ($vars !== []) {
            $compiler->raw(', [');
            foreach ($vars as $var) {
                $name = $var->getAttribute('name');
                $compiler->string('%' . $name . '%')->raw(' => ');
                if ($name === 'count' && $this->hasNode('count')) {
                    $compiler->raw('abs(')->subcompile($this->getNode('count'))->raw(')');
                } else {
                    $compiler->subcompile($var);
                }
                $compiler->raw(', ');
            }
            $compiler->raw('])');
        }
        $compiler->raw(";\n");
    }

    /**
     * @return array{0: Node, 1: list<ContextVariable>}
     */
    protected function compileString(Node $body): array
    {
        if ($body instanceof AbstractExpression) {
            return [$body, []];
        }

        $vars  = [];
        $msg   = '';
        $nodes = $body instanceof TextNode ? [$body] : $body;
        foreach ($nodes as $node) {
            if ($node instanceof PrintNode) {
                $n = $node->getNode('expr');
                while ($n instanceof FilterExpression) {
                    $n = $n->getNode('node');
                }
                $name   = $n->getAttribute('name');
                $msg   .= sprintf('%%%s%%', $name);
                $vars[] = new ContextVariable($name, $n->getTemplateLine());
            } elseif ($node instanceof TextNode) {
                $msg .= $node->getAttribute('data');
            }
        }

        return [new ConstantExpression(trim($msg), $body->getTemplateLine()), $vars];
    }
}
