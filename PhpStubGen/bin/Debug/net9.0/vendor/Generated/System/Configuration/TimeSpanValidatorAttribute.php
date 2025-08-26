<?php
declare(strict_types=1);

namespace System\Configuration;

/**
 * Stub generated from .NET type System.Configuration.TimeSpanValidatorAttribute
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Declaratively instructs .NET to perform time validation on a configuration property. This class cannot be inherited.
 */
class TimeSpanValidatorAttribute extends \System\Configuration\ConfigurationValidatorAttribute
{
    /**
     * @var \System\Configuration\ConfigurationValidatorBase
     * Gets an instance of the  class.
     */
    public $ValidatorInstance;

    /**
     * @var \System\TimeSpan
     * Gets the absolute minimum  value.
     */
    public $MinValue;

    /**
     * @var \System\TimeSpan
     * Gets the absolute maximum  value.
     */
    public $MaxValue;

    /**
     * @var string
     * Gets or sets the relative minimum  value.
     */
    public $MinValueString;

    /**
     * @var string
     * Gets or sets the relative maximum  value.
     */
    public $MaxValueString;

    /**
     * @var bool
     * Gets or sets a value that indicates whether to include or exclude the integers in the range as defined by  and .
     */
    public $ExcludeRange;

}
