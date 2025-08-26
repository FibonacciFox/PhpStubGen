<?php
declare(strict_types=1);

namespace System\Configuration;

/**
 * Stub generated from .NET type System.Configuration.CallbackValidatorAttribute
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Specifies a  object to use for code validation. This class cannot be inherited.
 */
class CallbackValidatorAttribute extends \System\Configuration\ConfigurationValidatorAttribute
{
    /**
     * @var \System\Configuration\ConfigurationValidatorBase
     * Gets the validator instance.
     */
    public $ValidatorInstance;

    /**
     * @var \System\Type
     * Gets or sets the type of the validator.
     */
    public $Type;

    /**
     * @var string
     * Gets or sets the name of the callback method.
     */
    public $CallbackMethodName;

}
