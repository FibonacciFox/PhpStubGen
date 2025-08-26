<?php
declare(strict_types=1);

namespace System\Text\Json\Serialization\Metadata;

/**
 * Stub generated from .NET type System.Text.Json.Serialization.Metadata.JsonParameterInfo
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class JsonParameterInfo
{
    /**
     * @var \System\Type
     */
    public $DeclaringType;

    /**
     * @var int
     */
    public $Position;

    /**
     * @var \System\Type
     */
    public $ParameterType;

    /**
     * @var string
     */
    public $Name;

    /**
     * @var bool
     */
    public $HasDefaultValue;

    /**
     * @var \System\Object
     */
    public $DefaultValue;

    /**
     * @var bool
     */
    public $IsNullable;

    /**
     * @var bool
     */
    public $IsMemberInitializer;

    /**
     * @var \System\Reflection\ICustomAttributeProvider
     */
    public $AttributeProvider;

}
