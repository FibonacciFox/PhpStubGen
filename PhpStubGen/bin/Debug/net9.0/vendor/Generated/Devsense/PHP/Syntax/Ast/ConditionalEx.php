<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.ConditionalEx
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Conditional expression.
 */
class ConditionalEx extends \Devsense\PHP\Syntax\Ast\Expression
{
    /**
     * @var \Devsense\PHP\Syntax\Ast\Operations
     */
    public $Operation;

    /**
     * @var \Devsense\PHP\Syntax\Ast\Expression
     * Condition
     */
    public $CondExpr;

    /**
     * @var \Devsense\PHP\Syntax\Ast\Expression
     * Expression evaluated when  is true. Can be null in case of ternary shortcut (?:).
     */
    public $TrueExpr;

    /**
     * @var \Devsense\PHP\Syntax\Ast\Expression
     * Expression evaluated when  is false
     */
    public $FalseExpr;

    /**
     * Call the right Visit* method on the given Visitor object.
     * @param \Devsense\PHP\Syntax\TreeVisitor $visitor Visitor to be called.
     * @return void
     */
    public function VisitMe($visitor) {}

}
