<?php
declare(strict_types=1);

namespace System\CodeDom;

/**
 * Stub generated from .NET type System.CodeDom.CodeTypeDeclaration
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a type declaration for a class, structure, interface, or enumeration.
 */
class CodeTypeDeclaration extends \System\CodeDom\CodeTypeMember
{
    /**
     * @var \System\Reflection\TypeAttributes
     * Gets or sets the attributes of the type.
     */
    public $TypeAttributes;

    /**
     * @var \System\CodeDom\CodeTypeReferenceCollection
     * Gets the base types of the type.
     */
    public $BaseTypes;

    /**
     * @var bool
     * Gets or sets a value indicating whether the type is a class or reference type.
     */
    public $IsClass;

    /**
     * @var bool
     * Gets or sets a value indicating whether the type is a value type (struct).
     */
    public $IsStruct;

    /**
     * @var bool
     * Gets or sets a value indicating whether the type is an enumeration.
     */
    public $IsEnum;

    /**
     * @var bool
     * Gets or sets a value indicating whether the type is an interface.
     */
    public $IsInterface;

    /**
     * @var bool
     * Gets or sets a value indicating whether the type declaration is complete or partial.
     */
    public $IsPartial;

    /**
     * @var \System\CodeDom\CodeTypeMemberCollection
     * Gets the collection of class members for the represented type.
     */
    public $Members;

    /**
     * @var \System\CodeDom\CodeTypeParameterCollection
     * Gets the type parameters for the type declaration.
     */
    public $TypeParameters;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when the  collection is accessed for the first time.
     * Use: $hook = $this->PopulateBaseTypes->add(callable $callback);
     */
    public $PopulateBaseTypes;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when the  collection is accessed for the first time.
     * Use: $hook = $this->PopulateMembers->add(callable $callback);
     */
    public $PopulateMembers;

}
