<?php
declare(strict_types=1);

namespace System\CodeDom;

/**
 * Stub generated from .NET type System.CodeDom.CodeBinaryOperatorExpression
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an expression that consists of a binary operation between two expressions.
 */
class CodeBinaryOperatorExpression extends \System\CodeDom\CodeExpression
{
    /**
     * @var \System\CodeDom\CodeExpression
     * Gets or sets the code expression on the right of the operator.
     */
    public $Right;

    /**
     * @var \System\CodeDom\CodeExpression
     * Gets or sets the code expression on the left of the operator.
     */
    public $Left;

    /**
     * @var \System\CodeDom\CodeBinaryOperatorType
     * Gets or sets the operator in the binary operator expression.
     */
    public $Operator;

}
