<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.WhileStmt
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a while-loop statement.
 */
class WhileStmt extends \Devsense\PHP\Syntax\Ast\Statement
{
    /**
     * @var \Devsense\PHP\Syntax\Ast\WhileStmt\Type
     * Type of statement
     */
    public $LoopType;

    /**
     * @var \Devsense\PHP\Syntax\Ast\Expression
     * Condition or a null reference for unbounded loop.
     */
    public $CondExpr;

    /**
     * @var \Devsense\PHP\Text\Span
     * Position of the header parentheses.
     */
    public $ParenthesesSpan;

    /**
     * @var \Devsense\PHP\Text\Span
     * Position of while keyword.
     */
    public $WhileSpan;

    /**
     * @var \Devsense\PHP\Syntax\Ast\Statement
     * Body of loop
     */
    public $Body;

    /**
     * Call the right Visit* method on the given Visitor object.
     * @param \Devsense\PHP\Syntax\TreeVisitor $visitor Visitor to be called.
     * @return void
     */
    public function VisitMe($visitor) {}

}
