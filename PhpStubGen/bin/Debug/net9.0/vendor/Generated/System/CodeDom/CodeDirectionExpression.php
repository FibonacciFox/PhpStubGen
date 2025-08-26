<?php
declare(strict_types=1);

namespace System\CodeDom;

/**
 * Stub generated from .NET type System.CodeDom.CodeDirectionExpression
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an expression used as a method invoke parameter along with a reference direction indicator.
 */
class CodeDirectionExpression extends \System\CodeDom\CodeExpression
{
    /**
     * @var \System\CodeDom\CodeExpression
     * Gets or sets the code expression to represent.
     */
    public $Expression;

    /**
     * @var \System\CodeDom\FieldDirection
     * Gets or sets the field direction for this direction expression.
     */
    public $Direction;

}
