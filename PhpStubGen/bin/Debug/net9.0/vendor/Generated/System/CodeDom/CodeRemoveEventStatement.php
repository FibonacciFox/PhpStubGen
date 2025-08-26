<?php
declare(strict_types=1);

namespace System\CodeDom;

/**
 * Stub generated from .NET type System.CodeDom.CodeRemoveEventStatement
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a statement that removes an event handler.
 */
class CodeRemoveEventStatement extends \System\CodeDom\CodeStatement
{
    /**
     * @var \System\CodeDom\CodeEventReferenceExpression
     * Gets or sets the event to remove a listener from.
     */
    public $Event;

    /**
     * @var \System\CodeDom\CodeExpression
     * Gets or sets the event handler to remove.
     */
    public $Listener;

}
