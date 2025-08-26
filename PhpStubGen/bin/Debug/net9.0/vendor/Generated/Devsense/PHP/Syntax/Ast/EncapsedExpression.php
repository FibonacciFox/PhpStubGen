<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.EncapsedExpression
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Expression representing an enclosed expression in parenthesis, braces or quotes.
 */
abstract class EncapsedExpression extends \Devsense\PHP\Syntax\Ast\Expression
{
    /**
     * @var \Devsense\PHP\Syntax\Tokens
     */
    public $OpenToken;

    /**
     * @var \Devsense\PHP\Syntax\Tokens
     */
    public $CloseToken;

    /**
     * @var \Devsense\PHP\Syntax\Ast\Expression
     */
    public $Expression;

    /**
     * @var \Devsense\PHP\Syntax\Ast\Operations
     */
    public $Operation;

    /**
     * @param \Devsense\PHP\Syntax\TreeVisitor $visitor
     * @return void
     */
    public function VisitMe($visitor) {}

}
