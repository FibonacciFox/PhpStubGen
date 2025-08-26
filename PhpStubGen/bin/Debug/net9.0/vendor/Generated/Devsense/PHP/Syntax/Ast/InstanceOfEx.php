<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.InstanceOfEx
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * instanceof expression.
 */
class InstanceOfEx extends \Devsense\PHP\Syntax\Ast\Expression
{
    /**
     * @var \Devsense\PHP\Syntax\Ast\Operations
     */
    public $Operation;

    /**
     * @var \Devsense\PHP\Syntax\Ast\Expression
     * Expression being tested
     */
    public $Expression;

    /**
     * @var \Devsense\PHP\Syntax\Ast\TypeRef
     * Type to test if  is of
     */
    public $ClassNameRef;

    /**
     * Call the right Visit* method on the given Visitor object.
     * @param \Devsense\PHP\Syntax\TreeVisitor $visitor Visitor to be called.
     * @return void
     */
    public function VisitMe($visitor) {}

}
