<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\FlowAnalysis;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.FlowAnalysis.TypeRefContext
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Context of  and  instances. Contains additional information for routine context like current namespace, current type context etc.
 */
class TypeRefContext
{
    /**
     * @method \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask AddToContext(\Pchp\CodeAnalysis\FlowAnalysis\TypeRefContext $context, \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask $mask)
     * @method \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask GetArrayTypeMask(\Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask $elementType)
     */
    /**
     * Ensures given type is in the context.
     * @param \Pchp\CodeAnalysis\Semantics\IBoundTypeRef $typeRef Type reference to be in the context.
     * @return int Index of the type within the context. Can return -1 if there is too many types in the context already.
     */
    public function AddToContext($typeRef) {}

    /**
     * Helper method that builds  for given type in this context.
     * @param \Pchp\CodeAnalysis\Semantics\IBoundTypeRef $typeref
     * @param bool $includesSubclasses
     * @return \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask
     */
    public function GetTypeMask($typeref, $includesSubclasses) {}

    /**
     * Gets type mask corresponding to .
     * @return \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask
     */
    public function GetSystemObjectTypeMask() {}

    /**
     * Gets type mask corresponding to NULL.
     * @return \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask
     */
    public function GetNullTypeMask() {}

    /**
     * Gets string type for this context.
     * @return \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask
     */
    public function GetStringTypeMask() {}

    /**
     * Gets PHP string type (a string builder for 8bit and UTF characters) for this context.
     * @return \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask
     */
    public function GetWritableStringTypeMask() {}

    /**
     * Gets int type for this context.
     * @return \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask
     */
    public function GetLongTypeMask() {}

    /**
     * Gets bool type for this context.
     * @return \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask
     */
    public function GetBooleanTypeMask() {}

    /**
     * Gets double type for this context.
     * @return \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask
     */
    public function GetDoubleTypeMask() {}

    /**
     * Gets number (int and double) type for this context.
     * @return \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask
     */
    public function GetNumberTypeMask() {}

    /**
     * Gets type mask of a resource type.
     * @return \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask
     */
    public function GetResourceTypeMask() {}

    /**
     * Gets type mask of a closure.
     * @return \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask
     */
    public function GetClosureTypeMask() {}

    /**
     * Gets type mask of all callable types.
     * @return \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask
     */
    public function GetCallableTypeMask() {}

    /**
     * Gets type mask of generic array with element of any type.
     * @return \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask
     */
    public function GetArrayTypeMask() {}

    /**
     * Gets self type for this context.
     * @return \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask
     */
    public function GetSelfTypeMask() {}

    /**
     * Gets type of $this in current context.
     * @return \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask
     */
    public function GetThisTypeMask() {}

    /**
     * Gets parent type for this context.
     * @return \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask
     */
    public function GetParentTypeMask() {}

    /**
     * Gets static type for this context.
     * @return \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask
     */
    public function GetStaticTypeMask() {}

    /**
     * Gets mask representing only array types in given mask. (Only bits corresponding to an array type will be set).
     * @param \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask $mask
     * @return \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask
     */
    public function GetArraysFromMask($mask) {}

    /**
     * Gets mask representing only object types in given mask. (Only bits corresponding to an object type will be set).
     * @param \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask $mask
     * @return \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask
     */
    public function GetObjectsFromMask($mask) {}

    /**
     * Gets mask representing only lambda types in given mask. (Only bits corresponding to a lambda type will be set).
     * @param \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask $mask
     * @return \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask
     */
    public function GetLambdasFromMask($mask) {}

    /**
     * Gets types referenced by given type mask.
     * @param \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask $mask
     * @return \Pchp\CodeAnalysis\FlowAnalysis\TypeRefContext\TypeRefEnumerable
     */
    public function GetTypes($mask) {}

    /**
     * Gets types of type object (classes, interfaces, traits) referenced by given type mask.
     * @param \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask $mask
     * @return \Pchp\CodeAnalysis\FlowAnalysis\TypeRefContext\TypeRefEnumerable
     */
    public function GetObjectTypes($mask) {}

    /**
     * Gets string representation of types contained in given type mask.
     * @param \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask $mask
     * @return string
     */
    public function ToString($mask) {}

    /**
     * Gets value indicating whether given type mask represents a number.
     * @param \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask $mask
     * @return bool
     */
    public function IsNumber($mask) {}

    /**
     * Gets value indicating the type represents NULL (not mixed).
     * @param \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask $mask
     * @return bool
     */
    public function IsNull($mask) {}

    /**
     * Gets value indicating the type represents NULL or void (not mixed).
     * @param \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask $mask
     * @return bool
     */
    public function IsNullOrVoid($mask) {}

    /**
     * Gets value indicating whether given type mask represents a string type (readonly or writable).
     * @param \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask $mask
     * @return bool
     */
    public function IsAString($mask) {}

    /**
     * Gets value indicating whether given type mask represents UTF16 readonly string.
     * @param \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask $mask
     * @return bool
     */
    public function IsReadonlyString($mask) {}

    /**
     * Gets value indicating whether given type mask represents a writablke string (string builder).
     * @param \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask $mask
     * @return bool
     */
    public function IsWritableString($mask) {}

    /**
     * Gets value indicating whether given type mask represents a boolean.
     * @param \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask $mask
     * @return bool
     */
    public function IsBoolean($mask) {}

    /**
     * Gets value indicating whether given type mask represents an integer type.
     * @param \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask $mask
     * @return bool
     */
    public function IsLong($mask) {}

    /**
     * Gets value indicating whether given type mask represents a double type.
     * @param \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask $mask
     * @return bool
     */
    public function IsDouble($mask) {}

    /**
     * Gets value indicating whether given type mask represents an object.
     * @param \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask $mask
     * @return bool
     */
    public function IsObject($mask) {}

    /**
     * Gets value indicating whether given type mask represents only object(s).
     * @param \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask $mask
     * @return bool
     */
    public function IsObjectOnly($mask) {}

    /**
     * Gets value indicating whether given type mask represents an array.
     * @param \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask $mask
     * @return bool
     */
    public function IsArray($mask) {}

    /**
     * Gets value indicating whether given type mask represents only array(s).
     * @param \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask $mask
     * @return bool
     */
    public function IsArrayOnly($mask) {}

    /**
     * Gets value indicating whether given type mask represents a lambda function or callable primitive type.
     * @param \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask $mask
     * @return bool
     */
    public function IsLambda($mask) {}

    /**
     * Gets value indicating whether given type can be null.
     * @param \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask $mask
     * @return bool
     */
    public function IsNullable($mask) {}

    /**
     * In case of array type, gets its possible element types.
     * @param \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask $mask
     * @return \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask
     */
    public function GetElementType($mask) {}

    /**
     * Remove NULL type from the given mask.
     * @param \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask $mask
     * @return \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask
     */
    public function WithoutNull($mask) {}

    /**
     * Returns whether there exists a type present possibly in both  and . The result is overapproximate - false result is ensured to be sound, but true result means it is possible but not certain (e.g. class hierarchy is not checked for object and array type compatibility).
     * @param \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask $a
     * @param \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask $b
     * @return bool
     */
    public function CanBeSameType($a, $b) {}

}
