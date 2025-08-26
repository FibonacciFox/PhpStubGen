<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.IncDecEx
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Post/pre increment/decrement expression.
 */
class IncDecEx extends \Devsense\PHP\Syntax\Ast\Expression
{
    /**
     * @var \Devsense\PHP\Syntax\Ast\Operations
     */
    public $Operation;

    /**
     * @var bool
     * Indicates incrementation.
     */
    public $Inc;

    /**
     * @var bool
     * Indicates post-incrementation or post-decrementation
     */
    public $Post;

    /**
     * @var \Devsense\PHP\Syntax\Ast\VariableUse
     * Variable being incremented/decremented
     */
    public $Variable;

    /**
     * Call the right Visit* method on the given Visitor object.
     * @param \Devsense\PHP\Syntax\TreeVisitor $visitor Visitor to be called.
     * @return void
     */
    public function VisitMe($visitor) {}

}
