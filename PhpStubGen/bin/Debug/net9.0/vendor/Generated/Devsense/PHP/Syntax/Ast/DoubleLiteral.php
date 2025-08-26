<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.DoubleLiteral
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Double literal.
 */
class DoubleLiteral extends \Devsense\PHP\Syntax\Ast\Literal
{
    /**
     * @var \Devsense\PHP\Syntax\Ast\NumberLiteralFlags
     */
    public $Flags;

    /**
     * @var \Devsense\PHP\Syntax\Ast\Operations
     */
    public $Operation;

    /**
     * @var float
     * Gets a value of the literal.
     */
    public $Value;

    /**
     * Call the right Visit* method on the given Visitor object.
     * @param \Devsense\PHP\Syntax\TreeVisitor $visitor Visitor to be called.
     * @return void
     */
    public function VisitMe($visitor) {}

}
