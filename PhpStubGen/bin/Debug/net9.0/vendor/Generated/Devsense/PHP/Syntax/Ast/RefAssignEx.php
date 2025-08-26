<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.RefAssignEx
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * By-reference assignment expression (&= PHP operator).
 */
class RefAssignEx extends \Devsense\PHP\Syntax\Ast\AssignEx
{
    /**
     * @var \Devsense\PHP\Syntax\Ast\Operations
     * Assignment operation.
     */
    public $Operation;

    /**
     * Call the right Visit* method on the given Visitor object.
     * @param \Devsense\PHP\Syntax\TreeVisitor $visitor Visitor to be called.
     * @return void
     */
    public function VisitMe($visitor) {}

}
