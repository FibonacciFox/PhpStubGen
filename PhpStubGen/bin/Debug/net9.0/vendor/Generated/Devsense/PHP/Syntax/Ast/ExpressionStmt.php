<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.ExpressionStmt
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Expression statement.
 */
class ExpressionStmt extends \Devsense\PHP\Syntax\Ast\Statement implements \Devsense\PHP\Syntax\Ast\IExpressionStatement
{
    /**
     * @var \Devsense\PHP\Syntax\Ast\Expression
     * Expression that repesents this statement
     */
    public $Expression;

    /**
     * Call the right Visit* method on the given Visitor object.
     * @param \Devsense\PHP\Syntax\TreeVisitor $visitor Visitor to be called.
     * @return void
     */
    public function VisitMe($visitor) {}

    /**
     * @return \Devsense\PHP\Syntax\Ast\IExpression
     */
    public function get_Expression() {}

}
