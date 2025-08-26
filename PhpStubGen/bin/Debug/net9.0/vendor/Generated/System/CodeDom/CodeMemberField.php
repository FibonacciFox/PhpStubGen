<?php
declare(strict_types=1);

namespace System\CodeDom;

/**
 * Stub generated from .NET type System.CodeDom.CodeMemberField
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a declaration for a field of a type.
 */
class CodeMemberField extends \System\CodeDom\CodeTypeMember
{
    /**
     * @var \System\CodeDom\CodeTypeReference
     * Gets or sets the type of the field.
     */
    public $Type;

    /**
     * @var \System\CodeDom\CodeExpression
     * Gets or sets the initialization expression for the field.
     */
    public $InitExpression;

}
