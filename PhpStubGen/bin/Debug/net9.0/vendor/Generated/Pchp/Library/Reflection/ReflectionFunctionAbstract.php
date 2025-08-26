<?php
declare(strict_types=1);

namespace Pchp\Library\Reflection;

/**
 * Stub generated from .NET type Pchp.Library.Reflection.ReflectionFunctionAbstract
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class ReflectionFunctionAbstract implements \Pchp\Library\Reflection\Reflector
{
    /**
     * @var string
     * Gets name of the function.
     */
    public $name;

    /**
     * @return \Pchp\Library\Reflection\ReflectionClass
     */
    public function getClosureScopeClass() {}

    /**
     * @return \System\Object
     */
    public function getClosureThis() {}

    /**
     * @return string
     */
    public function getDocComment() {}

    /**
     * @return int
     */
    public function getStartLine() {}

    /**
     * @return int
     */
    public function getEndLine() {}

    /**
     * @return \Pchp\Library\Reflection\ReflectionExtension
     */
    public function getExtension() {}

    /**
     * @return string
     */
    public function getExtensionName() {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @return string
     */
    public function getFileName($ctx) {}

    /**
     * @return string
     */
    public function getName() {}

    /**
     * @return string
     */
    public function getNamespaceName() {}

    /**
     * @return int
     */
    public function getNumberOfParameters() {}

    /**
     * @return int
     */
    public function getNumberOfRequiredParameters() {}

    /**
     * Get the parameters as an array of .
     * @param \Pchp\Core\Context $ctx
     * @return \Pchp\Core\PhpArray The parameters, as  objects.
     */
    public function getParameters($ctx) {}

    /**
     * @return \Pchp\Library\Reflection\ReflectionType
     */
    public function getReturnType() {}

    /**
     * @return string
     */
    public function getShortName() {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @return \Pchp\Core\PhpArray
     */
    public function getStaticVariables($ctx) {}

    /**
     * @return bool
     */
    public function hasReturnType() {}

    /**
     * @return bool
     */
    public function inNamespace() {}

    /**
     * @return bool
     */
    public function isClosure() {}

    /**
     * @return bool
     */
    public function isDeprecated() {}

    /**
     * @return bool
     */
    public function isGenerator() {}

    /**
     * @return bool
     */
    public function isInternal() {}

    /**
     * @return bool
     */
    public function isUserDefined() {}

    /**
     * @return bool
     */
    public function isVariadic() {}

    /**
     * @return bool
     */
    public function returnsReference() {}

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
