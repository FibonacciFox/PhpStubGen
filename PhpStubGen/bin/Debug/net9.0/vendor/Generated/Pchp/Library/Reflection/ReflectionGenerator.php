<?php
declare(strict_types=1);

namespace Pchp\Library\Reflection;

/**
 * Stub generated from .NET type Pchp.Library.Reflection.ReflectionGenerator
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class ReflectionGenerator
{
    /**
     * @param \Generator $generator
     * @return void
     */
    public function __construct($generator) {}

    /**
     * @return string
     */
    public function getExecutingFile() {}

    /**
     * @return \Generator
     */
    public function getExecutingGenerator() {}

    /**
     * @return int
     */
    public function getExecutingLine() {}

    /**
     * @return \Pchp\Library\Reflection\ReflectionFunctionAbstract
     */
    public function getFunction() {}

    /**
     * @return \System\Object
     */
    public function getThis() {}

    /**
     * @param int $options
     * @return \Pchp\Core\PhpArray
     */
    public function getTrace($options = null) {}

}
