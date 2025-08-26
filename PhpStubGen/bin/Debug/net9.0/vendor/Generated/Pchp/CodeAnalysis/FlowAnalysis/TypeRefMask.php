<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\FlowAnalysis;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.FlowAnalysis.TypeRefMask
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents type mask for .
 */
class TypeRefMask extends \System\ValueType
{
    /**
     * @var int
     * Each bit corresponds to a type within its .
     */
    public $Mask;

    /**
     * @var int
     * Gets the type mask flags part only.
     */
    public $Flags;

    /**
     * @var bool
     * Gets value indicating whether the type represents an any type.
     */
    public $IsAnyType;

    /**
     * @var bool
     * Gets value indicating whether the type information is not initialized.
     */
    public $IsUninitialized;

    /**
     * @var bool
     * Gets value indicating whether the type information is not initialized.
     */
    public $IsDefault;

    /**
     * @var bool
     * Gets value indicating whether the type represents void.
     */
    public $IsVoid;

    /**
     * @var bool
     * Gets or sets value indicating whether the type might represent an alias.
     */
    public $IsRef;

    /**
     * @var \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask
     * Gets copy of this type mask with the reference flag.
     */
    public $WithRefFlag;

    /**
     * @var \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask
     * Gets copy of this type mask without the reference flag.
     */
    public $WithoutRefFlag;

    /**
     * @var \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask
     * Gets copy of this type mask with the including subclasses flag.
     */
    public $WithSubclasses;

    /**
     * @var \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask
     * Gets copy of this type mask with the including subclasses flag.
     */
    public $WithoutSubclasses;

    /**
     * @var \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask
     * Gets bits corresponding to types only, excluding flags.
     */
    public $TypesMask;

    /**
     * @var bool
     * Gets value indicating whether given type mask represents a type including its subclasses.
     */
    public $IncludesSubclasses;

    /**
     * @var bool
     * Gets value indicating whether the mask represents just a single type reference.
     */
    public $IsSingleType;

    /**
     * @var \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask
     * Gets type mask representing any type.
     */
    public static $AnyType;

    /**
     * @method bool Equals(\Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask $other)
     * @method bool Equals(int $other)
     */
    /**
     * Creates type mask corresponding to a single type of given index.
     * @param int $index
     * @return \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask
     */
    public static function CreateFromTypeIndex($index) {}

    /**
     * Gets value indicating whether this type mask represents the type with given index.
     * @param int $index
     * @return bool
     */
    public function HasType($index) {}

    /**
     * Adds type with given index to the mask.
     * @param int $index
     * @return void
     */
    public function AddType($index) {}

    /**
     * Marks this as an aliased value.
     * @return void
     */
    public function SetIsRef() {}

    /**
     * Marks this as not an aliased value.
     * @return void
     */
    public function RemoveIsRef() {}

    /**
     * @param bool $isref
     * @return \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask
     */
    public function WithIsRef($isref) {}

    /**
     * Marks this type as it may include subclasses.
     * @return void
     */
    public function SetIncludesSubclasses() {}

    /**
     * @return int
     */
    public function GetHashCode() {}

    /**
     * @param \System\Object $obj
     * @return bool
     */
    public function Equals($obj) {}

    /**
     * @return string
     */
    public function ToString() {}

    /**
     * @param \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask $a
     * @param \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask $b
     * @return \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask
     */
    public static function Or($a, $b) {}

}
