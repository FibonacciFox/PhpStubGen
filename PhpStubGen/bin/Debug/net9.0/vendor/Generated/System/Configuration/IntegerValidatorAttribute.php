<?php
declare(strict_types=1);

namespace System\Configuration;

/**
 * Stub generated from .NET type System.Configuration.IntegerValidatorAttribute
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Declaratively instructs .NET to perform integer validation on a configuration property. This class cannot be inherited.
 */
class IntegerValidatorAttribute extends \System\Configuration\ConfigurationValidatorAttribute
{
    /**
     * @var \System\Configuration\ConfigurationValidatorBase
     * Gets an instance of the  class.
     */
    public $ValidatorInstance;

    /**
     * @var int
     * Gets or sets the minimum value allowed for the property.
     */
    public $MinValue;

    /**
     * @var int
     * Gets or sets the maximum value allowed for the property.
     */
    public $MaxValue;

    /**
     * @var bool
     * Gets or sets a value that indicates whether to include or exclude the integers in the range defined by the  and  property values.
     */
    public $ExcludeRange;

}
