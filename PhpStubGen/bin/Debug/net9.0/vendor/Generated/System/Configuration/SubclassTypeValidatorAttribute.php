<?php
declare(strict_types=1);

namespace System\Configuration;

/**
 * Stub generated from .NET type System.Configuration.SubclassTypeValidatorAttribute
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Declaratively instructs .NET to perform validation on a configuration property. This class cannot be inherited.
 */
class SubclassTypeValidatorAttribute extends \System\Configuration\ConfigurationValidatorAttribute
{
    /**
     * @var \System\Configuration\ConfigurationValidatorBase
     * Gets the validator attribute instance.
     */
    public $ValidatorInstance;

    /**
     * @var \System\Type
     * Gets the base type of the object being validated.
     */
    public $BaseClass;

}
