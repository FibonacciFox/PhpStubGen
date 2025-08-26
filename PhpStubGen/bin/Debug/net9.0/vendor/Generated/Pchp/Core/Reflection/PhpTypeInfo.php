<?php
declare(strict_types=1);

namespace Pchp\Core\Reflection;

/**
 * Stub generated from .NET type Pchp.Core.Reflection.PhpTypeInfo
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Runtime information about a type.
 */
class PhpTypeInfo implements \System\ICloneable
{
    /**
     * @var bool
     * Gets value indicating the type was declared in a users code. Otherwise the type was declared into application context.
     */
    public $IsUserType;

    /**
     * @var bool
     * Gets value indicating the type is an interface.
     */
    public $IsInterface;

    /**
     * @var bool
     * Gets value indicating the type is a trait.
     */
    public $IsTrait;

    /**
     * @var bool
     * Gets value indicating the type was declared within a PHP code.
     */
    public $IsPhpType;

    /**
     * @var string
     * Gets the associated PHP extension name.
     */
    public $ExtensionName;

    /**
     * @var string
     * Gets the full type name in PHP syntax, cannot be null or empty.
     */
    public $Name;

    /**
     * @var string
     * Gets the relative path to the file where the type is declared. Gets null if the type is from core, eval etc.
     */
    public $RelativePath;

    /**
     * @var \System\Reflection\TypeInfo
     * CLR type declaration.
     */
    public $Type;

    /**
     * @var \System\RuntimeTypeHandle
     * Gets  of corresponding type information.
     */
    public $TypeHandle;

    /**
     * @var \Pchp\Core\Reflection\TObjectCreator
     * Dynamically constructed delegate for object creation.
     */
    public $Creator;

    /**
     * @var bool
     * Gets value indicating the type can be publicly instantiated. If true, the class is not-abstract, not-trait, not-interface and has a public constructor.
     */
    public $isInstantiable;

    /**
     * @var \Pchp\Core\Reflection\PhpTypeInfo
     * Gets base type or null in case type does not extend another class.
     */
    public $BaseType;

    /**
     * @var \Pchp\Core\Reflection\TypeMethods
     * Gets collection of PHP methods in this type and base types.
     */
    public $RuntimeMethods;

    /**
     * @var \Pchp\Core\Reflection\TypeFields
     * Gets collection of PHP fields, static fields and constants declared in this type.
     */
    public $DeclaredFields;

    /**
     * @var \System\Reflection\FieldInfo
     * Gets field holding the array of runtime fields. Can be null.
     */
    public $RuntimeFieldsHolder;

    /**
     * Dynamically constructed delegate for object creation in specific type context.
     * @param \System\Type $caller Current type context in order to resolve only visible constructors.
     * @return \Pchp\Core\Reflection\TObjectCreator
     */
    public function ResolveCreator($caller) {}

    /**
     * @return \System\Object
     */
    public function Clone() {}

}
