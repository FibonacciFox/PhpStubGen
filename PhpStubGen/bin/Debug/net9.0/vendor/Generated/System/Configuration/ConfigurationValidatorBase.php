<?php
declare(strict_types=1);

namespace System\Configuration;

/**
 * Stub generated from .NET type System.Configuration.ConfigurationValidatorBase
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Acts as a base class for deriving a validation class so that a value of an object can be verified.
 */
abstract class ConfigurationValidatorBase
{
    /**
     * Determines whether an object can be validated based on type.
     * @param \System\Type $type The object type.
     * @return bool if the  parameter value matches the expected ; otherwise, .
     */
    public function CanValidate($type) {}

    /**
     * Determines whether the value of an object is valid.
     * @param \System\Object $value The object value.
     * @return void
     */
    public function Validate($value) {}

}
