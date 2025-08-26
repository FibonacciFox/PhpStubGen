<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.SwitchStmt
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Switch statement.
 */
class SwitchStmt extends \Devsense\PHP\Syntax\Ast\Statement
{
    /**
     * @var \Devsense\PHP\Syntax\Ast\Expression
     * Value to switch by
     */
    public $SwitchValue;

    /**
     * @var \Devsense\PHP\Text\Span
     * Position of the header parentheses encapsulating .
     */
    public $ParenthesesSpan;

    /**
     * @var array
     * Body of switch statement
     */
    public $SwitchItems;

    /**
     * @var \Devsense\PHP\Syntax\Tokens
     * A token that closes the block. Can be }, endswitch.
     */
    public $ClosingToken;

    /**
     * @var \Devsense\PHP\Text\Span
     * position.
     */
    public $ClosingTokenSpan;

    /**
     * Call the right Visit* method on the given Visitor object.
     * @param \Devsense\PHP\Syntax\TreeVisitor $visitor Visitor to be called.
     * @return void
     */
    public function VisitMe($visitor) {}

}
