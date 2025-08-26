<?php
declare(strict_types=1);

namespace Pchp\Library\Reflection;

/**
 * Stub generated from .NET type Pchp.Library.Reflection.ReflectionObject
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class ReflectionObject extends \Pchp\Library\Reflection\ReflectionClass
{
    /**
     * @param \System\Object $instance
     * @return void
     */
    public function __construct($instance) {}

    /**
     * @param int $filter
     * @return \Pchp\Core\PhpArray
     */
    public function getProperties($filter = null) {}

    /**
     * @param string $name
     * @return \Pchp\Library\Reflection\ReflectionProperty
     */
    public function getProperty($name) {}

}
