<?php
declare(strict_types=1);

namespace System\Configuration;

/**
 * Stub generated from .NET type System.Configuration.RegexStringValidatorAttribute
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Declaratively instructs .NET to perform string validation on a configuration property using a regular expression. This class cannot be inherited.
 */
class RegexStringValidatorAttribute extends \System\Configuration\ConfigurationValidatorAttribute
{
    /**
     * @var \System\Configuration\ConfigurationValidatorBase
     * Gets an instance of the  class.
     */
    public $ValidatorInstance;

    /**
     * @var string
     * Gets the string used to perform regular-expression validation.
     */
    public $Regex;

}
