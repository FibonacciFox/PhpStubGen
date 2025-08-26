<?php
declare(strict_types=1);

namespace Pchp\Library;

/**
 * Stub generated from .NET type Pchp.Library.Objects
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class Objects
{
    /**
     * @method bool class_exists(\Pchp\Core\Context $ctx, string $class_name, bool $autoload)
     * @method string get_class(\Pchp\Core\PhpValue $object)
     * @method string get_parent_class(\Pchp\Core\Context $ctx, \Pchp\Core\PhpValue $object)
     */
    /**
     * Tests whether the class given by  is derived from a class given by .
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param \Pchp\Core\PhpValue $object The object or the name of a class ().
     * @param string $class_name The name of a base class or interface.
     * @param bool $allow_string Whether class name can be used as . Otherwise only an object instance is allowed. This can be used to prevent from calling autoloader if the class doesn't exist.
     * @return bool true if  implements or extends , false otherwise.
     */
    public static function is_subclass_of($ctx, $object, $class_name, $allow_string = null) {}

    /**
     * Tests whether a given class is defined.
     * @param \Pchp\Core\Context $ctx Current runtime context.
     * @param string $class_name The name of the class.
     * @return bool true if the class given by  has been defined, false otherwise.
     */
    public static function class_exists($ctx, $class_name) {}

    /**
     * Tests whether a given interface is defined.
     * @param \Pchp\Core\Context $ctx Current runtime context.
     * @param string $interface_name The name of the interface.
     * @param bool $autoload Whether to attempt to call __autoload.
     * @return bool true if the interface given by  has been defined, false otherwise.
     */
    public static function interface_exists($ctx, $interface_name, $autoload = null) {}

    /**
     * Tests whether a given trait is defined.
     * @param \Pchp\Core\Context $ctx Current runtime context.
     * @param string $traitname The name of the trait.
     * @param bool $autoload Whether to attempt to call __autoload.
     * @return bool true if the trait given by  has been defined, false otherwise.
     */
    public static function trait_exists($ctx, $traitname, $autoload = null) {}

    /**
     * Returns the name of the callers class context.
     * @param string $tctx Current class context.
     * @return string Current class name.
     */
    public static function get_class($tctx) {}

    /**
     * Gets the name of the class the static method is called in.
     * @param \Pchp\Core\Reflection\PhpTypeInfo $static
     * @return string
     */
    public static function get_called_class($static) {}

    /**
     * Returns a  with names of all defined classes (system and user).
     * @param \Pchp\Core\Context $ctx
     * @return \Pchp\Core\PhpArray of class names.
     */
    public static function get_declared_classes($ctx) {}

    /**
     * Returns a  with names of all defined interfaces (system and user).
     * @param \Pchp\Core\Context $ctx
     * @return \Pchp\Core\PhpArray of interface names.
     */
    public static function get_declared_interfaces($ctx) {}

    /**
     * Returns a  with names of all defined traits (system and user).
     * @param \Pchp\Core\Context $ctx
     * @return \Pchp\Core\PhpArray of traits names.
     */
    public static function get_declared_traits($ctx) {}

    /**
     * Retrieves the parent class name for current object from which this function is called.
     * @param \System\RuntimeTypeHandle $caller
     * @return string
     */
    public static function get_parent_class($caller) {}

    /**
     * Tests whether 's class is derived from a class given by .
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param \Pchp\Core\PhpValue $object The object to test.
     * @param string $class_name The name of the class.
     * @param bool $allow_string If this parameter set to FALSE, string class name as object is not allowed. This also prevents from calling autoloader if the class doesn't exist.
     * @return bool true if the object  belongs to  class or a class which is a subclass of , false otherwise.
     */
    public static function is_a($ctx, $object, $class_name, $allow_string = null) {}

    /**
     * Gets the properties of the given object.
     * @param \System\RuntimeTypeHandle $caller Caller context.
     * @param \System\Object $object
     * @return \Pchp\Core\PhpArray Returns an associative array of defined object accessible non-static properties for the specified object in scope. If a property has not been assigned a value, it will be returned with a NULL value.
     */
    public static function get_object_vars($caller, $object) {}

    /**
     * Returns an array of mangled object properties. Does not respect property visibility.
     * @param \System\Object $object
     * @return \Pchp\Core\PhpArray Returns an associative array of defined object accessible non-static properties.
     */
    public static function get_mangled_object_vars($object) {}

    /**
     * Get the default properties of the given class.
     * @param \Pchp\Core\Context $ctx
     * @param \System\RuntimeTypeHandle $caller
     * @param string $class_name
     * @return \Pchp\Core\PhpArray Returns an associative array of declared properties visible from the current scope, with their default value. The resulting array elements are in the form of varname => value. In case of an error, it returns FALSE.
     */
    public static function get_class_vars($ctx, $caller, $class_name) {}

    /**
     * Checks if the class method exists in the given object.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param \Pchp\Core\PhpValue $object An object instance or a class name.
     * @param string $method The method name.
     * @return bool Returns TRUE if the method given by  has been defined for the given object, FALSE otherwise.
     */
    public static function method_exists($ctx, $object, $method) {}

    /**
     * Verifies whether a property has been defined for the given object object or class.
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\PhpValue $object_or_class
     * @param string $property_name
     * @return bool
     */
    public static function property_exists($ctx, $object_or_class, $property_name) {}

    /**
     * Returns all methods defined in the specified class or class of specified object, and its predecessors.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param \System\RuntimeTypeHandle $caller The caller of the method to resolve visible properties properly. Can be UnknownTypeDesc.
     * @param \Pchp\Core\PhpValue $class The object () or the name of a class ().
     * @return \Pchp\Core\PhpArray Array of all methods defined in .
     */
    public static function get_class_methods($ctx, $caller, $class) {}

    /**
     * Creates an alias named  based on the user defined class . The aliased class is exactly the same as the original class.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $user_class_name Existing original class name.
     * @param string $alias_name The alias name for the class.
     * @param bool $autoload Whether to autoload if the original class is not found.
     * @return bool true on success.
     */
    public static function class_alias($ctx, $user_class_name, $alias_name, $autoload = null) {}

}
