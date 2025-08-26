<?php
declare(strict_types=1);

namespace System\Configuration;

/**
 * Stub generated from .NET type System.Configuration.SettingsPropertyValue
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Contains the value of a settings property that can be loaded and stored by an instance of .
 */
class SettingsPropertyValue
{
    /**
     * @var string
     * Gets the name of the property from the associated  object.
     */
    public $Name;

    /**
     * @var bool
     * Gets or sets whether the value of a  object has changed.
     */
    public $IsDirty;

    /**
     * @var \System\Configuration\SettingsProperty
     * Gets the  object.
     */
    public $Property;

    /**
     * @var bool
     * Gets a Boolean value specifying whether the value of the  object is the default value as defined by the  property value on the associated  object.
     */
    public $UsingDefaultValue;

    /**
     * @var bool
     * Gets or sets whether the value of a  object has been deserialized.
     */
    public $Deserialized;

    /**
     * @var \System\Object
     * Gets or sets the value of the  object.
     */
    public $PropertyValue;

    /**
     * @var \System\Object
     * Gets or sets the serialized value of the  object.
     */
    public $SerializedValue;

}
