<?php
declare(strict_types=1);

namespace Pchp\Library\Reflection;

/**
 * Stub generated from .NET type Pchp.Library.Reflection.ReflectionParameter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The  class retrieves information about function's or method's parameters.  To introspect function parameters, first create an instance of the  or classes and then use their method to retrieve an array of parameters.
 */
class ReflectionParameter implements \Pchp\Library\Reflection\Reflector
{
    /**
     * @var string
     */
    public $name;

    /**
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\PhpValue $function
     * @param \Pchp\Core\PhpValue $parameter
     * @return void
     */
    public function __construct($ctx, $function, $parameter) {}

    /**
     * @return bool
     */
    public function allowsNull() {}

    /**
     * @return bool
     */
    public function canBePassedByValue() {}

    /**
     * @param string $function
     * @param string $parameter
     * @param bool $return
     * @return string
     */
    public static function export($function, $parameter, $return = null) {}

    /**
     * @return \Pchp\Library\Reflection\ReflectionClass
     */
    public function getClass() {}

    /**
     * @return \Pchp\Library\Reflection\ReflectionClass
     */
    public function getDeclaringClass() {}

    /**
     * @return \Pchp\Library\Reflection\ReflectionFunctionAbstract
     */
    public function getDeclaringFunction() {}

    /**
     * @return \Pchp\Core\PhpValue
     */
    public function getDefaultValue() {}

    /**
     * @return string
     */
    public function getDefaultValueConstantName() {}

    /**
     * @return string
     */
    public function getName() {}

    /**
     * @return int
     */
    public function getPosition() {}

    /**
     * @return \Pchp\Library\Reflection\ReflectionType
     */
    public function getType() {}

    /**
     * @return bool
     */
    public function hasType() {}

    /**
     * @return bool
     */
    public function isArray() {}

    /**
     * @return bool
     */
    public function isCallable() {}

    /**
     * @return bool
     */
    public function isDefaultValueAvailable() {}

    /**
     * @return bool
     */
    public function isDefaultValueConstant() {}

    /**
     * @return bool
     */
    public function isOptional() {}

    /**
     * @return bool
     */
    public function isPassedByReference() {}

    /**
     * @return bool
     */
    public function isVariadic() {}

    /**
     * @param string $class_name
     * @param int $flags
     * @return \Pchp\Core\PhpArray
     */
    public function getAttributes($class_name = null, $flags = null) {}

    /**
     * @return string
     */
    public function __toString() {}

    /**
     * @return string
     */
    public function ToString() {}

}
