<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.EncapsedExpression.StringEncapsedExpression
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Expression representing a concat expression enclosed in quotes or labels.
 */
abstract class StringEncapsedExpression extends \Devsense\PHP\Syntax\Ast\EncapsedExpression
{
    /**
     * @var string
     */
    public $OpenLabel;

    /**
     * @var string
     */
    public $CloseLabel;

}
