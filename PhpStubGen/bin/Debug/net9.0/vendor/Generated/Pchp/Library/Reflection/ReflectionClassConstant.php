<?php
declare(strict_types=1);

namespace Pchp\Library\Reflection;

/**
 * Stub generated from .NET type Pchp.Library.Reflection.ReflectionClassConstant
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class ReflectionClassConstant implements \Pchp\Library\Reflection\Reflector
{
    /**
     * @var string
     */
    public $name;

    /**
     * @var string
     */
    public $class;

    /**
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\PhpValue $class
     * @param string $name
     * @return void
     */
    public function __construct($ctx, $class, $name) {}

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
     * @return string
     */
    public function __toString() {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @return \Pchp\Core\PhpValue
     */
    public function getValue($ctx) {}

    /**
     * @param string $class_name
     * @param int $flags
     * @return \Pchp\Core\PhpArray
     */
    public function getAttributes($class_name = null, $flags = null) {}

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
     * @param \Pchp\Core\PhpValue $class
     * @param string $name
     * @param bool $return
     * @return string
     */
    public static function export($class, $name, $return = null) {}

}
