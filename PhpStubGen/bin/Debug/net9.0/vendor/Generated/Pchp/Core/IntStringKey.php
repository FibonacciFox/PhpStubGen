<?php
declare(strict_types=1);

namespace Pchp\Core;

/**
 * Stub generated from .NET type Pchp.Core.IntStringKey
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents both integer or string array key.
 */
class IntStringKey extends \System\ValueType
{
    /**
     * @var int
     * Integer value iff  return false.
     */
    public $Integer;

    /**
     * @var string
     * String value iff  return true.
     */
    public $String;

    /**
     * @var \System\Object
     * Gets array key,  or  as object.
     */
    public $Object;

    /**
     * @var bool
     * Gets value indicating the key is an empty string. Equivalent to  which is "".
     */
    public $IsEmpty;

    /**
     * @var bool
     */
    public $IsString;

    /**
     * @var bool
     */
    public $IsInteger;

    /**
     * @method bool Equals(\Pchp\Core\IntStringKey $other)
     * @method bool Equals(int $ikey)
     * @method bool Equals(int $lkey)
     * @method bool Equals(string $skey)
     */
    /**
     * Creates the  from a string representation. Checks for numeric value, and creates either string key or int key.
     * @param string $value A string or null.
     * @return \Pchp\Core\IntStringKey Properly created key.
     */
    public static function FromString($value) {}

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
     * @param \Pchp\Core\IntStringKey $other
     * @return int
     */
    public function CompareTo($other) {}

}
