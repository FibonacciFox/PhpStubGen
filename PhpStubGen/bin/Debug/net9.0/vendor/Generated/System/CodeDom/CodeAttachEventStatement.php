<?php
declare(strict_types=1);

namespace System\CodeDom;

/**
 * Stub generated from .NET type System.CodeDom.CodeAttachEventStatement
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a statement that attaches an event-handler delegate to an event.
 */
class CodeAttachEventStatement extends \System\CodeDom\CodeStatement
{
    /**
     * @var \System\CodeDom\CodeEventReferenceExpression
     * Gets or sets the event to attach an event-handler delegate to.
     */
    public $Event;

    /**
     * @var \System\CodeDom\CodeExpression
     * Gets or sets the new event-handler delegate to attach to the event.
     */
    public $Listener;

}
