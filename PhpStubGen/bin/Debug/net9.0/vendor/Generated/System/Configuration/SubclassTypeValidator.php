<?php
declare(strict_types=1);

namespace System\Configuration;

/**
 * Stub generated from .NET type System.Configuration.SubclassTypeValidator
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Validates that an object is a derived class of a specified type.
 */
class SubclassTypeValidator extends \System\Configuration\ConfigurationValidatorBase
{
    /**
     * Determines whether an object can be validated based on type.
     * @param \System\Type $type The object type.
     * @return bool if the  parameter matches a type that can be validated; otherwise, .
     */
    public function CanValidate($type) {}

    /**
     * Determines whether the value of an object is valid.
     * @param \System\Object $value The object value.
     * @return void
     */
    public function Validate($value) {}

}
