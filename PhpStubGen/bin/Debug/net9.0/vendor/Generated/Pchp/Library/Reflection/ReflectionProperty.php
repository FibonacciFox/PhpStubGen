<?php
declare(strict_types=1);

namespace Pchp\Library\Reflection;

/**
 * Stub generated from .NET type Pchp.Library.Reflection.ReflectionProperty
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class ReflectionProperty implements \Pchp\Library\Reflection\Reflector
{
    /**
     * @var string
     * Name of the property.
     */
    public $name;

    /**
     * @var string
     * Name of the class where the property is defined.
     */
    public $class;

    /**
     * @method void setValue(\Pchp\Core\Context $ctx, \System\Object $object, \Pchp\Core\PhpValue $value)
     */
    /**
     * @return string
     */
    public function __toString() {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\PhpValue $class
     * @param string $name
     * @return void
     */
    public function __construct($ctx, $class, $name) {}

    /**
     * @param \Pchp\Core\PhpValue $class
     * @param string $name
     * @param bool $return
     * @return string
     */
    public static function export($class, $name, $return = null) {}

    /**
     * @return \Pchp\Library\Reflection\ReflectionClass
     */
    public function getDeclaringClass() {}

    /**
     * @return string
     */
    public function getDocComment() {}

    /**
     * @return int
     */
    public function getModifiers() {}

    /**
     * @return string
     */
    public function getName() {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @param \System\Object $object
     * @return \Pchp\Core\PhpValue
     */
    public function getValue($ctx, $object = null) {}

    /**
     * @return bool
     */
    public function isDefault() {}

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
     * Sets static property value.
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\PhpValue $value
     * @return void
     */
    public function setValue($ctx, $value) {}

    /**
     * @param string $class_name
     * @param int $flags
     * @return \Pchp\Core\PhpArray
     */
    public function getAttributes($class_name = null, $flags = null) {}

    /**
     * Checks whether a property is initialized.
     * @param \Pchp\Core\Context $ctx
     * @param \System\Object $object
     * @return bool
     */
    public function isInitialized($ctx, $object = null) {}

}
