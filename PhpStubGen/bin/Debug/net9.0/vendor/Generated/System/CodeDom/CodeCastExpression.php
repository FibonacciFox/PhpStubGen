<?php
declare(strict_types=1);

namespace System\CodeDom;

/**
 * Stub generated from .NET type System.CodeDom.CodeCastExpression
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an expression cast to a data type or interface.
 */
class CodeCastExpression extends \System\CodeDom\CodeExpression
{
    /**
     * @var \System\CodeDom\CodeTypeReference
     * Gets or sets the destination type of the cast.
     */
    public $TargetType;

    /**
     * @var \System\CodeDom\CodeExpression
     * Gets or sets the expression to cast.
     */
    public $Expression;

}
