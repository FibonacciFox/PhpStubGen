<?php
declare(strict_types=1);

namespace Pchp\Library\Reflection;

/**
 * Stub generated from .NET type Pchp.Library.Reflection.ReflectionClass
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class ReflectionClass implements \Pchp\Library\Reflection\Reflector, \Pchp\Core\IPhpCloneable
{
    /**
     * @var string
     * Gets name of the class.
     */
    public $name;

    /**
     * @method void setStaticPropertyValue(\Pchp\Core\Context $ctx, string $name, \Pchp\Core\PhpValue $def_value)
     */
    /**
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\PhpValue $class
     * @return void
     */
    public function __construct($ctx, $class) {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @param string $name
     * @return \Pchp\Core\PhpValue
     */
    public function getConstant($ctx, $name) {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @return \Pchp\Core\PhpArray
     */
    public function getConstants($ctx) {}

    /**
     * Gets class constants.
     * @return \Pchp\Core\PhpArray
     */
    public function getReflectionConstants() {}

    /**
     * @param string $name
     * @return \Pchp\Library\Reflection\ReflectionClassConstant
     */
    public function getReflectionConstant($name) {}

    /**
     * Gets the constructor of the class.
     * @return \Pchp\Library\Reflection\ReflectionMethod A  object reflecting the class' constructor, or NULL if the class has no constructor.
     */
    public function getConstructor() {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @return \Pchp\Core\PhpArray
     */
    public function getDefaultProperties($ctx) {}

    /**
     * @return string
     */
    public function getDocComment() {}

    /**
     * @return \Pchp\Library\Reflection\ReflectionExtension
     */
    public function getExtension() {}

    /**
     * @return string
     */
    public function getExtensionName() {}

    /**
     * Gets the filename of the file in which the class has been defined
     * @param \Pchp\Core\Context $ctx Current runtime context
     * @return string Returns the filename of the file in which the class has been defined. If the class is defined in the PHP core or in a PHP extension, FALSE is returned.
     */
    public function getFileName($ctx) {}

    /**
     * @return \Pchp\Core\PhpArray
     */
    public function getInterfaceNames() {}

    /**
     * @return \Pchp\Core\PhpArray
     */
    public function getInterfaces() {}

    /**
     * Gets a  for a class method.
     * @param string $name The method name to reflect, throws if the method doesn't exist.
     * @return \Pchp\Library\Reflection\ReflectionMethod A .
     */
    public function getMethod($name) {}

    /**
     * @param int $filter
     * @return \Pchp\Core\PhpArray
     */
    public function getMethods($filter = null) {}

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
    public function getNamespaceName() {}

    /**
     * @return \Pchp\Library\Reflection\ReflectionClass
     */
    public function getParentClass() {}

    /**
     * Retrieves reflected properties.
     * @param int $filter Optional filter. A bit mask of modifiers (see  constants).
     * @return \Pchp\Core\PhpArray
     */
    public function getProperties($filter = null) {}

    /**
     * @param string $class_name
     * @param int $flags
     * @return \Pchp\Core\PhpArray
     */
    public function getAttributes($class_name = null, $flags = null) {}

    /**
     * @param string $name
     * @return \Pchp\Library\Reflection\ReflectionProperty
     */
    public function getProperty($name) {}

    /**
     * @return string
     */
    public function getShortName() {}

    /**
     * @return int
     */
    public function getStartLine() {}

    /**
     * @return int
     */
    public function getEndLine() {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @return \Pchp\Core\PhpArray
     */
    public function getStaticProperties($ctx) {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @param string $name
     * @return \Pchp\Core\PhpValue
     */
    public function getStaticPropertyValue($ctx, $name) {}

    /**
     * @param string $name
     * @param \Pchp\Core\PhpValue $value
     * @return void
     */
    public function setStaticPropertyValue($name, $value) {}

    /**
     * @return \Pchp\Core\PhpArray
     */
    public function getTraitAliases() {}

    /**
     * @return \Pchp\Core\PhpArray
     */
    public function getTraitNames() {}

    /**
     * @return \Pchp\Core\PhpArray
     */
    public function getTraits() {}

    /**
     * @param string $name
     * @return bool
     */
    public function hasConstant($name) {}

    /**
     * @param string $name
     * @return bool
     */
    public function hasMethod($name) {}

    /**
     * @param string $name
     * @return bool
     */
    public function hasProperty($name) {}

    /**
     * @param string $interface
     * @return bool
     */
    public function implementsInterface($interface) {}

    /**
     * @return bool
     */
    public function inNamespace() {}

    /**
     * @return bool
     */
    public function isAbstract() {}

    /**
     * @return bool
     */
    public function isAnonymous() {}

    /**
     * Determines whether the class can be cloned.
     * @return bool
     */
    public function isCloneable() {}

    /**
     * @return bool
     */
    public function isFinal() {}

    /**
     * @param \System\Object $object
     * @return bool
     */
    public function isInstance($object) {}

    /**
     * @return bool
     */
    public function isInstantiable() {}

    /**
     * @return bool
     */
    public function isInterface() {}

    /**
     * @return bool
     */
    public function isInternal() {}

    /**
     * @return bool
     */
    public function isIterateable() {}

    /**
     * @return bool
     */
    public function isIterable() {}

    /**
     * Checks if the class is a subclass of a specified class or implements a specified interface.
     * @param \Pchp\Core\Context $ctx Current runtime context
     * @param string $class The class name being checked against.
     * @return bool Returns TRUE on success or FALSE on failure.
     */
    public function isSubclassOf($ctx, $class) {}

    /**
     * @return bool
     */
    public function isTrait() {}

    /**
     * @return bool
     */
    public function isUserDefined() {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @param array $args
     * @return \System\Object
     */
    public function newInstance($ctx, $args) {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\PhpArray $args
     * @return \System\Object
     */
    public function newInstanceArgs($ctx, $args) {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @return \System\Object
     */
    public function newInstanceWithoutConstructor($ctx) {}

    /**
     * @param \Pchp\Core\PhpValue $argument
     * @param bool $return
     * @return string
     */
    public static function export($argument, $return = null) {}

    /**
     * @return string
     */
    public function __toString() {}

    /**
     * Returns the object clone.
     * @return \System\Object
     */
    public function Clone() {}

}
