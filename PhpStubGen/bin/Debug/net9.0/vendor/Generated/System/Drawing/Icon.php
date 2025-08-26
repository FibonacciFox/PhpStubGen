<?php
declare(strict_types=1);

namespace System\Drawing;

/**
 * Stub generated from .NET type System.Drawing.Icon
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class Icon extends \System\MarshalByRefObject implements \System\ICloneable, \System\IDisposable, \System\Runtime\Serialization\ISerializable
{
    /**
     * @var \System\IntPtr
     */
    public $Handle;

    /**
     * @var int
     */
    public $Height;

    /**
     * @var \System\Drawing\Size
     */
    public $Size;

    /**
     * @var int
     */
    public $Width;

    /**
     * @return \System\Object
     */
    public function Clone() {}

    /**
     * @return void
     */
    public function Dispose() {}

    /**
     * @param string $filePath
     * @return \System\Drawing\Icon
     */
    public static function ExtractAssociatedIcon($filePath) {}

    /**
     * @param \System\IntPtr $handle
     * @return \System\Drawing\Icon
     */
    public static function FromHandle($handle) {}

    /**
     * @param \System\IO\Stream $outputStream
     * @return void
     */
    public function Save($outputStream) {}

    /**
     * @return \System\Drawing\Bitmap
     */
    public function ToBitmap() {}

    /**
     * @return string
     */
    public function ToString() {}

    /**
     * @param \System\Runtime\Serialization\SerializationInfo $info
     * @param \System\Runtime\Serialization\StreamingContext $context
     * @return void
     */
    public function GetObjectData($info, $context) {}

}
