<?php
declare(strict_types=1);

namespace System\Reflection\Metadata;

/**
 * Stub generated from .NET type System.Reflection.Metadata.SignatureHeader
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the signature characteristics specified by the leading byte of signature blobs.
 */
class SignatureHeader extends \System\ValueType
{
    /**
     * @var int
     * Gets the raw value of the header byte.
     */
    public $RawValue;

    /**
     * @var \System\Reflection\Metadata\SignatureCallingConvention
     * Gets the calling convention.
     */
    public $CallingConvention;

    /**
     * @var \System\Reflection\Metadata\SignatureKind
     * Gets the signature kind.
     */
    public $Kind;

    /**
     * @var \System\Reflection\Metadata\SignatureAttributes
     * Gets the signature attributes.
     */
    public $Attributes;

    /**
     * @var bool
     * Gets a value that indicates whether this  structure has the  signature attribute.
     */
    public $HasExplicitThis;

    /**
     * @var bool
     * Gets a value that indicates whether this  structure has the  signature attribute.
     */
    public $IsInstance;

    /**
     * @var bool
     * Gets a value that indicates whether this  structure has the  signature attribute.
     */
    public $IsGeneric;

    /**
     * @method bool Equals(\System\Reflection\Metadata\SignatureHeader $other)
     */
    /**
     * Compares the specified object with this  for equality.
     * @param \System\Object $obj The object to compare.
     * @return bool true if the objects are equal; otherwise, false.
     */
    public function Equals($obj) {}

    /**
     * Gets a hash code for the current object.
     * @return int A hash code for the current object.
     */
    public function GetHashCode() {}

    /**
     * Returns a string that represents the current object.
     * @return string A string that represents the current object.
     */
    public function ToString() {}

}
