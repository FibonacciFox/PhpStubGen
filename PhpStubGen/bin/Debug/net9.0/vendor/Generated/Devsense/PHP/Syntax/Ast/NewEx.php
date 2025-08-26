<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.NewEx
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * new expression.
 */
class NewEx extends \Devsense\PHP\Syntax\Ast\VarLikeConstructUse
{
    /**
     * @var \Devsense\PHP\Syntax\Ast\Operations
     */
    public $Operation;

    /**
     * @var \Devsense\PHP\Syntax\Ast\Expression
     */
    public $IsMemberOf;

    /**
     * @var \Devsense\PHP\Syntax\Ast\TypeRef
     * Type of class being instantiated
     */
    public $ClassNameRef;

    /**
     * @var \Devsense\PHP\Syntax\Ast\CallSignature
     * Call signature of constructor
     */
    public $CallSignature;

    /**
     * Call the right Visit* method on the given Visitor object.
     * @param \Devsense\PHP\Syntax\TreeVisitor $visitor Visitor to be called.
     * @return void
     */
    public function VisitMe($visitor) {}

}
