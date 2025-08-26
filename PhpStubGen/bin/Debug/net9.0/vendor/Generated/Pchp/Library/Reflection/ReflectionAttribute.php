<?php
declare(strict_types=1);

namespace Pchp\Library\Reflection;

/**
 * Stub generated from .NET type Pchp.Library.Reflection.ReflectionAttribute
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The reflection attribute.
 */
class ReflectionAttribute
{
    /**
     * @var string
     */
    public $name;

    /**
     * Gets the attribute name.
     * @return string
     */
    public function getName() {}

    /**
     * Creates instance of the attribute class.
     * @param \Pchp\Core\Context $ctx
     * @return \System\Object
     */
    public function newInstance($ctx) {}

    /**
     * Get the array of attribute arguments.
     * @return \Pchp\Core\PhpArray
     */
    public function getArguments() {}

}
