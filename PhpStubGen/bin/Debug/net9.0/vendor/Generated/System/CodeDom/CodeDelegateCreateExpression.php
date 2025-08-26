<?php
declare(strict_types=1);

namespace System\CodeDom;

/**
 * Stub generated from .NET type System.CodeDom.CodeDelegateCreateExpression
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an expression that creates a delegate.
 */
class CodeDelegateCreateExpression extends \System\CodeDom\CodeExpression
{
    /**
     * @var \System\CodeDom\CodeTypeReference
     * Gets or sets the data type of the delegate.
     */
    public $DelegateType;

    /**
     * @var \System\CodeDom\CodeExpression
     * Gets or sets the object that contains the event-handler method.
     */
    public $TargetObject;

    /**
     * @var string
     * Gets or sets the name of the event handler method.
     */
    public $MethodName;

}
