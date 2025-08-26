<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.StringLiteral
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * String literal.
 */
abstract class StringLiteral extends \Devsense\PHP\Syntax\Ast\Literal
{
    /**
     * @var \Devsense\PHP\Syntax\Ast\Operations
     */
    public $Operation;

    /**
     * @var string
     * A value of the literal as .
     */
    public $Value;

    /**
     * @method \Devsense\PHP\Syntax\Ast\StringLiteral Create(\Devsense\PHP\Text\Span $span, \Devsense\PHP\Syntax\Ast\IStringLiteralValue $value)
     */
    /**
     * Initializes a new instance of the StringLiteral class.
     * @param \Devsense\PHP\Text\Span $span
     * @param string $value
     * @return \Devsense\PHP\Syntax\Ast\StringLiteral
     */
    public static function Create($span, $value) {}

    /**
     * Call the right Visit* method on the given Visitor object.
     * @param \Devsense\PHP\Syntax\TreeVisitor $visitor Visitor to be called.
     * @return void
     */
    public function VisitMe($visitor) {}

}
