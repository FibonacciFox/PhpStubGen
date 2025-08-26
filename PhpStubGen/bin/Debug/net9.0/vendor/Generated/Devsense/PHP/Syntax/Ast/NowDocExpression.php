<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.EncapsedExpression.NowDocExpression
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Expression representing a nowdoc expression.
 */
class NowDocExpression extends \Devsense\PHP\Syntax\Ast\EncapsedExpression\StringEncapsedExpression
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
     * @var string
     */
    public $OpenLabel;

    /**
     * @var string
     */
    public $CloseLabel;

    /**
     * @var string
     * NOWDOC label
     */
    public $Label;

}
