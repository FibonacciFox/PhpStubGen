<?php
declare(strict_types=1);

namespace Pchp\Library\Reflection;

/**
 * Stub generated from .NET type Pchp.Library.Reflection.ReflectionFunction
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class ReflectionFunction extends \Pchp\Library\Reflection\ReflectionFunctionAbstract
{
    /**
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\PhpValue $name
     * @return void
     */
    public function __construct($ctx, $name) {}

    /**
     * @param string $name
     * @param bool $return
     * @return string
     */
    public static function export($name, $return = null) {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @return \Closure
     */
    public function getClosure($ctx) {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @param array $args
     * @return \Pchp\Core\PhpValue
     */
    public function invoke($ctx, $args) {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\PhpArray $args
     * @return \Pchp\Core\PhpValue
     */
    public function invokeArgs($ctx, $args) {}

    /**
     * @return bool
     */
    public function isDisabled() {}

    /**
     * @return bool
     */
    public function isClosure() {}

    /**
     * @return \System\Object
     */
    public function getClosureThis() {}

    /**
     * @return \Pchp\Library\Reflection\ReflectionClass
     */
    public function getClosureScopeClass() {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @return string
     */
    public function getFileName($ctx) {}

}
