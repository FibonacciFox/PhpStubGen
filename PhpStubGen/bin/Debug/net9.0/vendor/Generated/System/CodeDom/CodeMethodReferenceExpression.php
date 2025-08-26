<?php
declare(strict_types=1);

namespace System\CodeDom;

/**
 * Stub generated from .NET type System.CodeDom.CodeMethodReferenceExpression
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a reference to a method.
 */
class CodeMethodReferenceExpression extends \System\CodeDom\CodeExpression
{
    /**
     * @var \System\CodeDom\CodeExpression
     * Gets or sets the expression that indicates the method to reference.
     */
    public $TargetObject;

    /**
     * @var string
     * Gets or sets the name of the method to reference.
     */
    public $MethodName;

    /**
     * @var \System\CodeDom\CodeTypeReferenceCollection
     * Gets the type arguments for the current generic method reference expression.
     */
    public $TypeArguments;

}
