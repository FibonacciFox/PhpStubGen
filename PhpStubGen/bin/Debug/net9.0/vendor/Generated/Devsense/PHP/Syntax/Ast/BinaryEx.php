<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.BinaryEx
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Binary expression.
 */
class BinaryEx extends \Devsense\PHP\Syntax\Ast\Expression implements \Devsense\PHP\Syntax\Ast\IBinaryExpression
{
    /**
     * @var \Devsense\PHP\Syntax\Ast\Expression
     */
    public $LeftExpr;

    /**
     * @var \Devsense\PHP\Syntax\Ast\Expression
     */
    public $RightExpr;

    /**
     * @var \Devsense\PHP\Syntax\Ast\Operations
     */
    public $Operation;

    /**
     * Call the right Visit* method on the given Visitor object.
     * @param \Devsense\PHP\Syntax\TreeVisitor $visitor Visitor to be called.
     * @return void
     */
    public function VisitMe($visitor) {}

    /**
     * @return \Devsense\PHP\Syntax\Ast\IExpression
     */
    public function get_Left() {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\IExpression $value
     * @return void
     */
    public function set_Left($value) {}

    /**
     * @return \Devsense\PHP\Syntax\Ast\IExpression
     */
    public function get_Right() {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\IExpression $value
     * @return void
     */
    public function set_Right($value) {}

}
