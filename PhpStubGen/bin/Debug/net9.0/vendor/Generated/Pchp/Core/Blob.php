<?php
declare(strict_types=1);

namespace Pchp\Core;

/**
 * Stub generated from .NET type Pchp.Core.PhpString.Blob
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Writeable string representation consisting of both Unicode ( or []) and Single-byte characters ([]).
 */
class Blob implements \Pchp\Core\Text\IMutableString
{
    /**
     * @var bool
     * Gets value indicating the string contains  in addition to unicode .
     */
    public $ContainsBinaryData;

    /**
     * @var bool
     * Gets value indicating the string is empty.
     */
    public $IsEmpty;

    /**
     * @var bool
     * Gets value indicating that this instance of data is shared and cannot be written to.
     */
    public $IsShared;

    /**
     * @var int
     * Gets the count of characters and binary characters.
     */
    public $Length;

    /**
     * @method void Append(\Pchp\Core\PhpString $value)
     * @method void Add(\Pchp\Core\PhpString\Blob $value)
     * @method void Add(array $value)
     * @method void Add(array $value)
     * @method void Add(\Pchp\Core\PhpString $value)
     * @method void Add(\Pchp\Core\PhpValue $value, \Pchp\Core\Context $ctx)
     * @method string ToString(\System\Text\Encoding $encoding)
     * @method array ToBytes(\System\Text\Encoding $encoding)
     * @method \Pchp\Core\PhpValue GetItemValue(\Pchp\Core\PhpValue $index)
     * @method void SetItemValue(\Pchp\Core\IntStringKey $key, \Pchp\Core\PhpValue $value)
     */
    /**
     * Makes this instance of string data shared and returns self.
     * @return \Pchp\Core\PhpString\Blob This instance.
     */
    public function AddRef() {}

    /**
     * @return \Pchp\Core\PhpString\Blob
     */
    public function ReleaseOne() {}

    /**
     * Creates instance of  with pre-allocated buckets.
     * @param int $capacity
     * @return \Pchp\Core\PhpString\Blob
     */
    public static function Create($capacity) {}

    /**
     * @param string $value
     * @return void
     */
    public function Append($value) {}

    /**
     * @param string $value
     * @return void
     */
    public function Add($value) {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @return void
     */
    public function Output($ctx) {}

    /**
     * @param \System\Text\Encoding $encoding
     * @return int
     */
    public function GetByteCount($encoding) {}

    /**
     * @return string
     */
    public function ToString() {}

    /**
     * @param \System\Text\Encoding $encoding
     * @param \System\Text\StringBuilder $builder
     * @return void
     */
    public function GetChars($encoding, $builder) {}

    /**
     * Gets string encoded into array of bytes according to corrent string encoding.
     * @param \Pchp\Core\Context $ctx
     * @return array
     */
    public function ToBytes($ctx) {}

    /**
     * @return bool
     */
    public function ToBoolean() {}

    /**
     * Gets value at given index. Gets void value in case the key is not found.
     * @param \Pchp\Core\IntStringKey $key
     * @return \Pchp\Core\PhpValue
     */
    public function GetItemValue($key) {}

    /**
     * @param \Pchp\Core\PhpValue $index
     * @param \Pchp\Core\PhpValue $value
     * @return void
     */
    public function SetItemValue($index, $value) {}

    /**
     * @param \Pchp\Core\PhpString\Blob $other
     * @return bool
     */
    public function Equals($other) {}

    /**
     * @param int $index
     * @return \Pchp\Core\Text\BlobChar
     */
    public function get_Item($index) {}

    /**
     * @param int $index
     * @param \Pchp\Core\Text\BlobChar $value
     * @return void
     */
    public function set_Item($index, $value) {}

    /**
     * @return int
     */
    public function get_Length() {}

}
