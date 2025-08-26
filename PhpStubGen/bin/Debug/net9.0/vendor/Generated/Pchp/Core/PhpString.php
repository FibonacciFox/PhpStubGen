<?php
declare(strict_types=1);

namespace Pchp\Core;

/**
 * Stub generated from .NET type Pchp.Core.PhpString
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * String builder providing fast concatenation and character replacements for hybrid strings (both unicode and binary).
 */
class PhpString extends \System\ValueType implements \Pchp\Core\IPhpConvertible
{
    /**
     * @var int
     * Gets the count of characters and binary characters.
     */
    public $Length;

    /**
     * @var bool
     * Gets value indicating the string contains  instead of unicode .
     */
    public $ContainsBinaryData;

    /**
     * @var bool
     * Gets value indicating the string is empty or uninitialized.
     */
    public $IsEmpty;

    /**
     * @var bool
     * The value is not initialized, representing NULL.
     */
    public $IsDefault;

    /**
     * @var \Pchp\Core\PhpString
     * Empty immutable string representing the  ("").
     */
    public static $Empty;

    /**
     * @method string ToString(\Pchp\Core\Context $ctx)
     * @method string ToString(\System\Text\Encoding $encoding)
     * @method array ToBytes(\System\Text\Encoding $encoding)
     */
    /**
     * Operator.
     * @param array $value
     * @return \Pchp\Core\PhpString
     */
    public static function ToPhpString($value) {}

    /**
     * @return \Pchp\Core\PhpString
     */
    public function DeepCopy() {}

    /**
     * Creates  referencing an existing .
     * @param \Pchp\Core\PhpString\Blob $blob
     * @return \Pchp\Core\PhpString
     */
    public static function From($blob) {}

    /**
     * Gets mutable access to the string value.
     * @return \Pchp\Core\PhpString\Blob
     */
    public function EnsureWritable() {}

    /**
     * @return bool
     */
    public function ToBoolean() {}

    /**
     * @return float
     */
    public function ToDouble() {}

    /**
     * @return int
     */
    public function ToLong() {}

    /**
     * @return string
     */
    public function ToString() {}

    /**
     * @return \System\Object
     */
    public function ToClass() {}

    /**
     * @return \Pchp\Core\PhpArray
     */
    public function ToArray() {}

    /**
     * Creates copy of this string. Internally only increases refcount.
     * @return \System\Object
     */
    public function Clone() {}

    /**
     * Operator that checks the string is default/uninitialized not containing any value.
     * @param \Pchp\Core\PhpString $value
     * @return bool
     */
    public static function IsNull($value) {}

    /**
     * Copies portion of this instance to the target string.
     * @param \Pchp\Core\PhpString\Blob $target
     * @param int $startIndex
     * @param int $length
     * @return void
     */
    public function CopyTo($target, $startIndex, $length) {}

    /**
     * Gets bytes count when converted to bytes using provided .
     * @param \System\Text\Encoding $encoding Encoding to be used to decode bytes from unicode string segments.
     * @return int Resulting bytes count.
     */
    public function GetByteCount($encoding) {}

    /**
     * Gets instance of blob that is not shared.
     * @param \Pchp\Core\PhpString $str
     * @return \Pchp\Core\PhpString\Blob
     */
    public static function AsWritable($str) {}

    /**
     * Gets read-only array access to the string. For write access, use .
     * @param \Pchp\Core\PhpString $str
     * @return \Pchp\Core\PhpString\Blob
     */
    public static function AsArray($str) {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @return array
     */
    public function ToBytes($ctx) {}

    /**
     * @return \Pchp\Core\PhpNumber
     */
    public function ToNumber() {}

}
