<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.ConditionalStmt
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class ConditionalStmt extends \Devsense\PHP\Syntax\Ast\AstNode
{
    /**
     * @var \Devsense\PHP\Syntax\Ast\Expression
     * Condition or a null reference for the case of "else" branch.
     */
    public $Condition;

    /**
     * @var \Devsense\PHP\Text\Span
     * Position of the header parentheses encapsulating . If it is "else" branch with no , it is set to .
     */
    public $ParenthesesSpan;

    /**
     * @var \Devsense\PHP\Syntax\Ast\Statement
     * The branch statement.
     */
    public $Statement;

}
