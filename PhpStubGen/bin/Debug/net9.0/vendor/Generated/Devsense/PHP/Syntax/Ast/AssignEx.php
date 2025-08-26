<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.AssignEx
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Base class for assignment expressions (by-value and by-ref).
 */
abstract class AssignEx extends \Devsense\PHP\Syntax\Ast\Expression implements \Devsense\PHP\Syntax\Ast\IAssignmentEx
{
    /**
     * @var \Devsense\PHP\Syntax\Ast\VarLikeConstructUse
     * Target of assignment
     */
    public $LValue;

    /**
     * @var \Devsense\PHP\Syntax\Ast\Expression
     * Expression being assigned
     */
    public $RValue;

    /**
     * @return \Devsense\PHP\Syntax\Ast\IExpression
     */
    public function get_Target() {}

    /**
     * @return \Devsense\PHP\Syntax\Ast\IExpression
     */
    public function get_RValue() {}

}
