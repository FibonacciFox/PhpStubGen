<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.FinallyItem
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a finally-block.
 */
class FinallyItem extends \Devsense\PHP\Syntax\Ast\LangElement
{
    /**
     * @var \Devsense\PHP\Syntax\Ast\BlockStmt
     * Statements in the finally block
     */
    public $Body;

    /**
     * @param \Devsense\PHP\Syntax\TreeVisitor $visitor
     * @return void
     */
    public function VisitMe($visitor) {}

}
