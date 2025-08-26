<?php
declare(strict_types=1);

namespace Pchp\Core;

/**
 * Stub generated from .NET type Pchp.Core.PhpAlias
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an aliased value.
 */
abstract class PhpAlias implements \Pchp\Core\IPhpConvertible
{
    /**
     * @var \Pchp\Core\PhpValue
     * Gets or sets the underlying value.
     */
    public $Value;

    /**
     * @var int
     * Gets references count. If greater than zero, the  acts like a reference.
     */
    public $ReferenceCount;

    /**
     * @var \Pchp\Core\PhpTypeCode
     */
    public $TypeCode;

    /**
     * @method string ToString(\Pchp\Core\Context $ctx)
     */
    /**
     * @return \Pchp\Core\PhpAlias
     */
    public function ReleaseRef() {}

    /**
     * @param \Pchp\Core\PhpValue $value
     * @return \Pchp\Core\PhpAlias
     */
    public static function Create($value) {}

    /**
     * Ensures the underlying value is an object and gets its instance. Cannot be null.
     * @return \System\Object
     */
    public function EnsureObject() {}

    /**
     * Ensures the underlying value is an array and gets its instance. Cannot be null.
     * @return \Pchp\Core\IPhpArray
     */
    public function EnsureArray() {}

    /**
     * Ensures underlying value as a writable string and gets the containing .
     * @return \Pchp\Core\PhpString\Blob
     */
    public function EnsureWritableString() {}

    /**
     * Implements &[] operator on . Ensures the value is an array and item at given  is an alias.
     * @param \Pchp\Core\PhpValue $index
     * @param bool $quiet
     * @return \Pchp\Core\PhpAlias
     */
    public function EnsureItemAlias($index, $quiet = null) {}

    /**
     * Performs deep copy of the value. If the value is referenced, the method returns this instance of , otherwise the value is copied.
     * @return \Pchp\Core\PhpValue
     */
    public function DeepCopy() {}

    /**
     * @return float
     */
    public function ToDouble() {}

    /**
     * @return int
     */
    public function ToLong() {}

    /**
     * @return bool
     */
    public function ToBoolean() {}

    /**
     * @return \System\Object
     */
    public function ToClass() {}

    /**
     * @return \Pchp\Core\PhpArray
     */
    public function ToArray() {}

    /**
     * Casts the value to object instance. Non-object values are wrapped to .
     * @return \System\Object
     */
    public function ToObject() {}

    /**
     * @return \System\Object
     */
    public function AsObject() {}

    /**
     * @return \Pchp\Core\PhpNumber
     */
    public function ToNumber() {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @return \Pchp\Core\PhpString
     */
    public function ToPhpString($ctx) {}

    /**
     * @return string
     */
    public function ToString() {}

    /**
     * @return bool
     */
    public function IsEmpty() {}

}
