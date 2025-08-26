<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.TryStmt
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a try-catch statement.
 */
class TryStmt extends \Devsense\PHP\Syntax\Ast\Statement
{
    /**
     * @var \Devsense\PHP\Syntax\Ast\BlockStmt
     * A block containing the list of statements contained in the try-block.
     */
    public $Body;

    /**
     * @var array
     * A list of catch statements catching exceptions thrown inside the try block.
     */
    public $Catches;

    /**
     * @var \Devsense\PHP\Syntax\Ast\FinallyItem
     * A list of statements contained in the finally-block. Can be a null reference.
     */
    public $FinallyItem;

    /**
     * Call the right Visit* method on the given Visitor object.
     * @param \Devsense\PHP\Syntax\TreeVisitor $visitor Visitor to be called.
     * @return void
     */
    public function VisitMe($visitor) {}

}
