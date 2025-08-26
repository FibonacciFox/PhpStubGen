<?php
declare(strict_types=1);

namespace System\CodeDom;

/**
 * Stub generated from .NET type System.CodeDom.CodeTypeReference
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a reference to a type.
 */
class CodeTypeReference extends \System\CodeDom\CodeObject
{
    /**
     * @var \System\CodeDom\CodeTypeReference
     * Gets or sets the type of the elements in the array.
     */
    public $ArrayElementType;

    /**
     * @var int
     * Gets or sets the array rank of the array.
     */
    public $ArrayRank;

    /**
     * @var string
     * Gets or sets the name of the type being referenced.
     */
    public $BaseType;

    /**
     * @var \System\CodeDom\CodeTypeReferenceOptions
     * Gets or sets the code type reference option.
     */
    public $Options;

    /**
     * @var \System\CodeDom\CodeTypeReferenceCollection
     * Gets the type arguments for the current generic type reference.
     */
    public $TypeArguments;

}
