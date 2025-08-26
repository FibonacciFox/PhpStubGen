<?php
declare(strict_types=1);

namespace System\Configuration;

/**
 * Stub generated from .NET type System.Configuration.CallbackValidator
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides dynamic validation of an object.
 */
class CallbackValidator extends \System\Configuration\ConfigurationValidatorBase
{
    /**
     * Determines whether the type of the object can be validated.
     * @param \System\Type $type The type of object.
     * @return bool if the  parameter matches the type used as the first parameter when creating an instance of ; otherwise, .
     */
    public function CanValidate($type) {}

    /**
     * Determines whether the value of an object is valid.
     * @param \System\Object $value The value of an object.
     * @return void
     */
    public function Validate($value) {}

}
