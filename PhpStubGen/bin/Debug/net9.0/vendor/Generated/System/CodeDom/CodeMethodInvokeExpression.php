<?php
declare(strict_types=1);

namespace System\CodeDom;

/**
 * Stub generated from .NET type System.CodeDom.CodeMethodInvokeExpression
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an expression that invokes a method.
 */
class CodeMethodInvokeExpression extends \System\CodeDom\CodeExpression
{
    /**
     * @var \System\CodeDom\CodeMethodReferenceExpression
     * Gets or sets the method to invoke.
     */
    public $Method;

    /**
     * @var \System\CodeDom\CodeExpressionCollection
     * Gets the parameters to invoke the method with.
     */
    public $Parameters;

}
