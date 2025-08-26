<?php
declare(strict_types=1);

namespace Pchp\Core;

/**
 * Stub generated from .NET type Pchp.Core.PhpValue
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a PHP value.
 */
class PhpValue extends \System\ValueType implements \Pchp\Core\IPhpConvertible
{
    /**
     * @var bool
     * Gets value indicating whether the value is a NULL or undefined.
     */
    public $IsNull;

    /**
     * @var bool
     * Gets value indicating whether the value is considered to be empty.
     */
    public $IsEmpty;

    /**
     * @var bool
     * The structure was not initialized.
     */
    public $IsDefault;

    /**
     * @var bool
     * Gets value indicating the value is FALSE or &FALSE.
     */
    public $IsFalse;

    /**
     * @var bool
     * Gets value indicating whether the value is an alias containing another value.
     */
    public $IsAlias;

    /**
     * @var bool
     * Gets value indicating the value represents an object.
     */
    public $IsObject;

    /**
     * @var bool
     * Gets value indicating the value represents a resource object.
     */
    public $IsResource;

    /**
     * @var bool
     * Gets value indicating the value represents PHP array.
     */
    public $IsArray;

    /**
     * @var bool
     * Gets value indicating the value represents boolean.
     */
    public $IsBoolean;

    /**
     * @var bool
     * Gets value indicating this variable after dereferencing is a scalar variable.
     */
    public $IsScalar;

    /**
     * @var int
     * Gets the long field of the value. Does not perform a conversion, expects the value is of type long.
     */
    public $Long;

    /**
     * @var float
     * Gets the double field of the value. Does not perform a conversion, expects the value is of type double.
     */
    public $Double;

    /**
     * @var bool
     * Gets the boolean field of the value. Does not perform a conversion, expects the value is of type boolean.
     */
    public $Boolean;

    /**
     * @var string
     * Gets the object field of the value as string. Does not perform a conversion, expects the value is of type (readonly UTF16) string.
     */
    public $String;

    /**
     * @var \Pchp\Core\PhpString
     * Gets the object field of the value as PHP writable string. Does not perform a conversion, expects the value is of type (writable UTF16 or single-byte) string.
     */
    public $MutableString;

    /**
     * @var \System\Object
     * Gets underlaying reference object.
     */
    public $Object;

    /**
     * @var \Pchp\Core\PhpArray
     * Gets underlaying array object.
     */
    public $Array;

    /**
     * @var \Pchp\Core\PhpAlias
     * Gets underlaying alias object.
     */
    public $Alias;

    /**
     * @var \Pchp\Core\PhpTypeCode
     * Gets the underlaying value type.
     */
    public $TypeCode;

    /**
     * @var string
     * Debug textual representation of the value.
     */
    public $DisplayString;

    /**
     * @method string ToString(\Pchp\Core\Context $ctx)
     * @method bool Equals(\Pchp\Core\PhpValue $other)
     * @method \System\Object ToClr(\System\Type $type)
     * @method \Pchp\Core\PhpValue Create(int $value)
     * @method \Pchp\Core\PhpValue Create(float $value)
     * @method \Pchp\Core\PhpValue Create(int $value)
     * @method \Pchp\Core\PhpValue Create(bool $value)
     * @method \Pchp\Core\PhpValue Create(string $value)
     * @method \Pchp\Core\PhpValue Create(\Pchp\Core\PhpString $value)
     * @method \Pchp\Core\PhpValue Create(\Pchp\Core\PhpArray $value)
     * @method \Pchp\Core\PhpValue Create(\Pchp\Core\IPhpArray $value)
     * @method \Pchp\Core\PhpValue Create(\Pchp\Core\PhpAlias $value)
     * @method \Pchp\Core\PhpValue Create(\Pchp\Core\IntStringKey $value)
     * @method \Pchp\Core\PhpValue Create(int $value)
     * @method \Pchp\Core\PhpValue CreateAlias(\Pchp\Core\PhpValue $value)
     * @method \Pchp\Core\PhpValue FromClr(\Pchp\Core\PhpValue $value)
     * @method array FromClr(array $values)
     */
    /**
     * Explicit conversion to .
     * @return bool
     */
    public function ToBoolean() {}

    /**
     * Explicit conversion to .
     * @return int
     */
    public function ToLong() {}

    /**
     * Explicit conversion to .
     * @return float
     */
    public function ToDouble() {}

    /**
     * @return float
     */
    public function ToDecimal() {}

    /**
     * @return \System\Object
     */
    public function ToClass() {}

    /**
     * Gets value converted to string using default configuration options.
     * @return string
     */
    public function ToString() {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @return string
     */
    public function ToStringOrThrow($ctx) {}

    /**
     * Implicit conversion to string, preserves null, throws if conversion is not possible.
     * @param \Pchp\Core\Context $ctx
     * @return string
     */
    public function AsString($ctx) {}

    /**
     * Conversion to .
     * @return int
     */
    public function ToInt() {}

    /**
     * Gets underlaying class instance or null.
     * @return \System\Object
     */
    public function AsObject() {}

    /**
     * Explicit cast to object. Non-object values are wrapped to .
     * @return \System\Object
     */
    public function ToObject() {}

    /**
     * Converts value to .  Value is converted according to PHP semantic: - array is returned as it is. - null is converted to an empty array. - scalars are converted to a new array containing a single item. - object is converted to a new array containing the object's properties.  This method cannot return a null reference.
     * @return \Pchp\Core\PhpArray
     */
    public function ToArray() {}

    /**
     * Wraps the value into , if value already contains the aliased value, it is returned as it is.
     * @return \Pchp\Core\PhpAlias
     */
    public function AsPhpAlias() {}

    /**
     * @param \System\Object $obj
     * @return bool
     */
    public function Equals($obj) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

    /**
     * @return \Pchp\Core\IntStringKey
     */
    public function ToIntStringKey() {}

    /**
     * Gets enumerator object used within foreach statement.
     * @param bool $aliasedValues
     * @param \System\RuntimeTypeHandle $caller
     * @return \Pchp\Core\IPhpEnumerator
     */
    public function GetForeachEnumerator($aliasedValues, $caller) {}

    /**
     * Compares two value operands.
     * @param \Pchp\Core\PhpValue $right The right operand.
     * @return int Comparison result. Zero for equality, negative value for this < , position value for this > .
     */
    public function Compare($right) {}

    /**
     * Performs strict comparison.
     * @param \Pchp\Core\PhpValue $right The right operand.
     * @return bool The value determining operands are strictly equal.
     */
    public function StrictEquals($right) {}

    /**
     * Gets callable wrapper for the object dynamic invocation.
     * @param \System\RuntimeTypeHandle $callerCtx
     * @param \System\Object $callerObj
     * @return \Pchp\Core\IPhpCallable
     */
    public function AsCallable($callerCtx = null, $callerObj = null) {}

    /**
     * Dereferences in case of an alias.
     * @return \Pchp\Core\PhpValue Not aliased value.
     */
    public function GetValue() {}

    /**
     * Accesses the value as an array and gets item at given index. Gets NULL value in case the key is not found.
     * @param \Pchp\Core\PhpValue $index
     * @param bool $quiet
     * @return \Pchp\Core\PhpValue
     */
    public function GetArrayItem($index, $quiet = null) {}

    /**
     * Creates a deep copy of PHP value. In case of scalars, the shallow copy is returned. In case of classes, the same reference is returned. In case of array or string, its copy is returned. In case of aliased value, the same alias is returned.
     * @return \Pchp\Core\PhpValue
     */
    public function DeepCopy() {}

    /**
     * Outputs current value to . Handles byte (8bit) strings and allows for chunked text to be streamed without costly concatenation.
     * @param \Pchp\Core\Context $ctx
     * @return void
     */
    public function Output($ctx) {}

    /**
     * Gets underlaying value or object as .
     * @return \System\Object
     */
    public function ToClr() {}

    /**
     * Calls corresponding Accept method on visitor.
     * @param \Pchp\Core\PhpVariableVisitor $visitor
     * @return void
     */
    public function Accept($visitor) {}

    /**
     * @param \Pchp\Core\PhpNumber $number
     * @return \Pchp\Core\PhpValue
     */
    public static function Create($number) {}

    /**
     * Creates value containing new  pointing to NULL value.
     * @return \Pchp\Core\PhpValue
     */
    public static function CreateAlias() {}

    /**
     * @param \System\Object $value
     * @return \Pchp\Core\PhpValue
     */
    public static function FromClass($value) {}

    /**
     * Implicitly converts a CLR type to PHP type.
     * @param \System\Object $value
     * @return \Pchp\Core\PhpValue
     */
    public static function FromClr($value) {}

}
