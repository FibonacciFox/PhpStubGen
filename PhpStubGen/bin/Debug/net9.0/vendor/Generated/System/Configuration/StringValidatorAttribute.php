<?php
declare(strict_types=1);

namespace System\Configuration;

/**
 * Stub generated from .NET type System.Configuration.StringValidatorAttribute
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Declaratively instructs .NET to perform string validation on a configuration property. This class cannot be inherited.
 */
class StringValidatorAttribute extends \System\Configuration\ConfigurationValidatorAttribute
{
    /**
     * @var \System\Configuration\ConfigurationValidatorBase
     * Gets an instance of the  class.
     */
    public $ValidatorInstance;

    /**
     * @var int
     * Gets or sets the minimum allowed value for the string to assign to the property.
     */
    public $MinLength;

    /**
     * @var int
     * Gets or sets the maximum length allowed for the string to assign to the property.
     */
    public $MaxLength;

    /**
     * @var string
     * Gets or sets the invalid characters for the property.
     */
    public $InvalidCharacters;

}
