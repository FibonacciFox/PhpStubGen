<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.ConcatEx
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a concatenation expression ('.' PHP operator).
 */
class ConcatEx extends \Devsense\PHP\Syntax\Ast\Expression implements \Devsense\PHP\Syntax\Ast\IConcatEx
{
    /**
     * @var \Devsense\PHP\Syntax\Ast\Operations
     * Operation used to concatenate the expressions.
     */
    public $Operation;

    /**
     * @var array
     * Expressions represented by the .
     */
    public $Expressions;

    /**
     * Call the right Visit* method on the given Visitor object.
     * @param \Devsense\PHP\Syntax\TreeVisitor $visitor Visitor to be called.
     * @return void
     */
    public function VisitMe($visitor) {}

}
