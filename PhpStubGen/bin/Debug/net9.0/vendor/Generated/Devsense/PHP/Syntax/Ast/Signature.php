<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.Signature
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class Signature extends \System\ValueType
{
    /**
     * @var bool
     */
    public $AliasReturn;

    /**
     * @var array
     */
    public $FormalParams;

    /**
     * @var \Devsense\PHP\Text\Span
     * Signature position including the parentheses.
     */
    public $Span;

}
