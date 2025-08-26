<?php
declare(strict_types=1);

namespace System\Configuration;

/**
 * Stub generated from .NET type System.Configuration.ConfigurationPropertyAttribute
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Declaratively instructs .NET to instantiate a configuration property. This class cannot be inherited.
 */
class ConfigurationPropertyAttribute extends \System\Attribute
{
    /**
     * @var string
     * Gets the name of the decorated configuration-element property.
     */
    public $Name;

    /**
     * @var \System\Object
     * Gets or sets the default value for the decorated property.
     */
    public $DefaultValue;

    /**
     * @var \System\Configuration\ConfigurationPropertyOptions
     * Gets or sets the  for the decorated configuration-element property.
     */
    public $Options;

    /**
     * @var bool
     * Gets or sets a value indicating whether this is the default property collection for the decorated configuration property.
     */
    public $IsDefaultCollection;

    /**
     * @var bool
     * Gets or sets a value indicating whether the decorated element property is required.
     */
    public $IsRequired;

    /**
     * @var bool
     * Gets or sets a value indicating whether this is a key property for the decorated element property.
     */
    public $IsKey;

}
