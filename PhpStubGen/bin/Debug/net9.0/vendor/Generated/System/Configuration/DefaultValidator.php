<?php
declare(strict_types=1);

namespace System\Configuration;

/**
 * Stub generated from .NET type System.Configuration.DefaultValidator
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides validation of an object. This class cannot be inherited.
 */
class DefaultValidator extends \System\Configuration\ConfigurationValidatorBase
{
    /**
     * Determines whether an object can be validated, based on type.
     * @param \System\Type $type The object type.
     * @return bool for all types being validated.
     */
    public function CanValidate($type) {}

    /**
     * Determines whether the value of an object is valid.
     * @param \System\Object $value The object value.
     * @return void
     */
    public function Validate($value) {}

}
