<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.BinaryStringLiteral
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * String literal.
 */
class BinaryStringLiteral extends \Devsense\PHP\Syntax\Ast\Literal implements \Devsense\PHP\Syntax\Ast\IStringLiteralValue
{
    /**
     * @var \Devsense\PHP\Syntax\Ast\Operations
     */
    public $Operation;

    /**
     * @var array
     * A value of the literal.
     */
    public $Value;

    /**
     * Call the right Visit* method on the given Visitor object.
     * @param \Devsense\PHP\Syntax\TreeVisitor $visitor Visitor to be called.
     * @return void
     */
    public function VisitMe($visitor) {}

    /**
     * @return bool
     */
    public function get_Contains8bitText() {}

    /**
     * Gets the  representation of the value, if possible.
     * @return string
     */
    public function ToString() {}

    /**
     * Gets the 8bit representation of the value, if possible.
     * @return array
     */
    public function ToBytes() {}

}
