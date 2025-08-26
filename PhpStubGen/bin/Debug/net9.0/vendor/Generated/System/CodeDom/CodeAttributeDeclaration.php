<?php
declare(strict_types=1);

namespace System\CodeDom;

/**
 * Stub generated from .NET type System.CodeDom.CodeAttributeDeclaration
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an attribute declaration.
 */
class CodeAttributeDeclaration
{
    /**
     * @var string
     * Gets or sets the name of the attribute being declared.
     */
    public $Name;

    /**
     * @var \System\CodeDom\CodeAttributeArgumentCollection
     * Gets the arguments for the attribute.
     */
    public $Arguments;

    /**
     * @var \System\CodeDom\CodeTypeReference
     * Gets the code type reference for the code attribute declaration.
     */
    public $AttributeType;

}
