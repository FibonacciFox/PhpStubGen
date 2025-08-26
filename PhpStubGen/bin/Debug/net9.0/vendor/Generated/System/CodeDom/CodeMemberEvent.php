<?php
declare(strict_types=1);

namespace System\CodeDom;

/**
 * Stub generated from .NET type System.CodeDom.CodeMemberEvent
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a declaration for an event of a type.
 */
class CodeMemberEvent extends \System\CodeDom\CodeTypeMember
{
    /**
     * @var \System\CodeDom\CodeTypeReference
     * Gets or sets the data type of the delegate type that handles the event.
     */
    public $Type;

    /**
     * @var \System\CodeDom\CodeTypeReference
     * Gets or sets the privately implemented data type, if any.
     */
    public $PrivateImplementationType;

    /**
     * @var \System\CodeDom\CodeTypeReferenceCollection
     * Gets or sets the data type that the member event implements.
     */
    public $ImplementationTypes;

}
