<?php
declare(strict_types=1);

namespace Pchp\Core\Reflection;

/**
 * Stub generated from .NET type Pchp.Core.Reflection.PhpPropertyInfo
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides runtime information about a PHP property or a PHP class constant.
 */
abstract class PhpPropertyInfo
{
    /**
     * @var \Pchp\Core\Reflection\PhpTypeInfo
     * Containing type information. Cannot be null.
     */
    public $ContainingType;

    /**
     * @var string
     * Gets the PHP property name.
     */
    public $PropertyName;

    /**
     * @var \System\Type
     * Gets the CLR type of the property.
     */
    public $PropertyType;

    /**
     * @var bool
     * Gets value indicating the property cannot change value. In such case, there is no property setter or the field is constant or readonly.
     */
    public $IsReadOnly;

    /**
     * @var \System\Reflection\FieldAttributes
     * Gets accessibility attributes.
     */
    public $Attributes;

    /**
     * @var \System\Reflection\MemberInfo
     * Gets underlaying CLR member.
     */
    public $Member;

    /**
     * @var bool
     * Gets value indicating whether the property is added in runtime, i.e. as an entry in the runtime fields array.
     */
    public $IsRuntimeProperty;

    /**
     * @var bool
     * Gets value indicating the property is static hence it does not require an instance object.
     */
    public $IsStatic;

    /**
     * @var bool
     * Gets value indicating the property is public.
     */
    public $IsPublic;

    /**
     * @var bool
     * Gets value indicating the property is public.
     */
    public $IsPrivate;

    /**
     * @var bool
     * Gets value indicating the property is protected (not public nor private). This might indicate CLR's internal, internal protected or protected.
     */
    public $IsProtected;

    /**
     * @var bool
     * Gets value indicating the descriptor corresponds to a class constant.
     */
    public $IsConstant;

    /**
     * @method bool IsVisible(\System\Type $caller)
     */
    /**
     * Gets the runtime value of the property.
     * @param \Pchp\Core\Context $ctx
     * @param \System\Object $instance
     * @return \Pchp\Core\PhpValue
     */
    public function GetValue($ctx, $instance) {}

    /**
     * Ensures the property value to be .
     * @param \Pchp\Core\Context $ctx
     * @param \System\Object $instance
     * @return \Pchp\Core\PhpAlias
     */
    public function EnsureAlias($ctx, $instance) {}

    /**
     * Ensures the property value to be instance of .
     * @param \Pchp\Core\Context $ctx
     * @param \System\Object $instance
     * @return \System\Object
     */
    public function EnsureObject($ctx, $instance) {}

    /**
     * Ensures the property value to be an array.
     * @param \Pchp\Core\Context $ctx
     * @param \System\Object $instance
     * @return \Pchp\Core\IPhpArray
     */
    public function EnsureArray($ctx, $instance) {}

    /**
     * Sets new value. Throws an exception in case of .
     * @param \Pchp\Core\Context $ctx
     * @param \System\Object $instance
     * @param \Pchp\Core\PhpValue $value
     * @return void
     */
    public function SetValue($ctx, $instance, $value) {}

    /**
     * Gets value indicating the property is visible in given class context.
     * @param \System\RuntimeTypeHandle $caller Class context. By default the method check if the property is publically visible.
     * @return bool
     */
    public function IsVisible($caller = null) {}

    /**
     * Gets  representing the property (field or property).
     * @param \System\Linq\Expressions\Expression $ctx Runtime context.
     * @param \System\Linq\Expressions\Expression $target Target instance. Can be null for static properties and constants.
     * @return \System\Linq\Expressions\Expression
     */
    public function Bind($ctx, $target) {}

}
