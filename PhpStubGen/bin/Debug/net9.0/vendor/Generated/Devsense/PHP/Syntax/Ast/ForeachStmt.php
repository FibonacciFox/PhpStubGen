<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.ForeachStmt
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a foreach statement.
 */
class ForeachStmt extends \Devsense\PHP\Syntax\Ast\Statement
{
    /**
     * @var \Devsense\PHP\Syntax\Ast\Expression
     * Array to enumerate through
     */
    public $Enumeree;

    /**
     * @var \Devsense\PHP\Syntax\Ast\ForeachVar
     * Variable to store key in (can be null)
     */
    public $KeyVariable;

    /**
     * @var \Devsense\PHP\Syntax\Ast\ForeachVar
     * Variable to store value in
     */
    public $ValueVariable;

    /**
     * @var \Devsense\PHP\Syntax\Ast\Statement
     * Body - statement in loop
     */
    public $Body;

    /**
     * Call the right Visit* method on the given Visitor object.
     * @param \Devsense\PHP\Syntax\TreeVisitor $visitor Visitor to be called.
     * @return void
     */
    public function VisitMe($visitor) {}

}
