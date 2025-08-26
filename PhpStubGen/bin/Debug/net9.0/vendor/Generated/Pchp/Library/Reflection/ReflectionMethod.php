<?php
declare(strict_types=1);

namespace Pchp\Library\Reflection;

/**
 * Stub generated from .NET type Pchp.Library.Reflection.ReflectionMethod
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class ReflectionMethod extends \Pchp\Library\Reflection\ReflectionFunctionAbstract
{
    /**
     * @var string
     */
    public $class;

    /**
     * @method void __construct(\Pchp\Core\Context $ctx, \Pchp\Core\PhpValue $class, string $name)
     */
    /**
     * @param \Pchp\Core\Context $ctx
     * @param string $class_method
     * @return void
     */
    public function __construct($ctx, $class_method) {}

    /**
     * @param string $class
     * @param string $name
     * @param bool $return
     * @return string
     */
    public static function export($class, $name, $return = null) {}

    /**
     * @param \System\Object $object
     * @return \Closure
     */
    public function getClosure($object) {}

    /**
     * @return \Pchp\Library\Reflection\ReflectionClass
     */
    public function getDeclaringClass() {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @return string
     */
    public function getFileName($ctx) {}

    /**
     * @return int
     */
    public function getModifiers() {}

    /**
     * Gets the method prototype (if there is one).
     * @return \Pchp\Library\Reflection\ReflectionMethod of the prototype.
     */
    public function getPrototype() {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @param \System\Object $object
     * @param array $args
     * @return \Pchp\Core\PhpValue
     */
    public function invoke($ctx, $object, $args) {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @param \System\Object $object
     * @param \Pchp\Core\PhpArray $args
     * @return \Pchp\Core\PhpValue
     */
    public function invokeArgs($ctx, $object, $args) {}

    /**
     * @return bool
     */
    public function isAbstract() {}

    /**
     * @return bool
     */
    public function isConstructor() {}

    /**
     * @return bool
     */
    public function isDestructor() {}

    /**
     * @return bool
     */
    public function isFinal() {}

    /**
     * @return bool
     */
    public function isPrivate() {}

    /**
     * @return bool
     */
    public function isProtected() {}

    /**
     * @return bool
     */
    public function isPublic() {}

    /**
     * @return bool
     */
    public function isStatic() {}

    /**
     * @param bool $accessible
     * @return void
     */
    public function setAccessible($accessible) {}

    /**
     * @return bool
     */
    public function hasReturnType() {}

}
