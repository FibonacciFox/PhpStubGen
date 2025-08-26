<?php
declare(strict_types=1);

namespace System\CodeDom;

/**
 * Stub generated from .NET type System.CodeDom.CodeDelegateInvokeExpression
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an expression that raises an event.
 */
class CodeDelegateInvokeExpression extends \System\CodeDom\CodeExpression
{
    /**
     * @var \System\CodeDom\CodeExpression
     * Gets or sets the event to invoke.
     */
    public $TargetObject;

    /**
     * @var \System\CodeDom\CodeExpressionCollection
     * Gets or sets the parameters to pass to the event handling methods attached to the event.
     */
    public $Parameters;

}
