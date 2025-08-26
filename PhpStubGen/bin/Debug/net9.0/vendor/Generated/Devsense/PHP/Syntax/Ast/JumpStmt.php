<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.JumpStmt
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a branching (jump) statement (return, continue, break).
 */
class JumpStmt extends \Devsense\PHP\Syntax\Ast\Statement
{
    /**
     * @var \Devsense\PHP\Syntax\Ast\JumpStmt\Types
     * Type of current statement
     */
    public $Type;

    /**
     * @var \Devsense\PHP\Syntax\Ast\Expression
     * In case of continue and break, it is number of loop statements to skip. Note that switch is considered to be a loop for this case In case of return, it represents the returned expression. Can be null.
     */
    public $Expression;

    /**
     * Call the right Visit* method on the given Visitor object.
     * @param \Devsense\PHP\Syntax\TreeVisitor $visitor Visitor to be called.
     * @return void
     */
    public function VisitMe($visitor) {}

}
