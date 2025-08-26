<?php
declare(strict_types=1);

namespace System\Text;

/**
 * Stub generated from .NET type System.Text.Encoding
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class Encoding implements \System\ICloneable
{
    /**
     * @var \System\Text\Encoding
     */
    public static $Default;

    /**
     * @var string
     */
    public $BodyName;

    /**
     * @var string
     */
    public $EncodingName;

    /**
     * @var string
     */
    public $HeaderName;

    /**
     * @var string
     */
    public $WebName;

    /**
     * @var int
     */
    public $WindowsCodePage;

    /**
     * @var bool
     */
    public $IsBrowserDisplay;

    /**
     * @var bool
     */
    public $IsBrowserSave;

    /**
     * @var bool
     */
    public $IsMailNewsDisplay;

    /**
     * @var bool
     */
    public $IsMailNewsSave;

    /**
     * @var bool
     */
    public $IsSingleByte;

    /**
     * @var \System\Text\EncoderFallback
     */
    public $EncoderFallback;

    /**
     * @var \System\Text\DecoderFallback
     */
    public $DecoderFallback;

    /**
     * @var bool
     */
    public $IsReadOnly;

    /**
     * @var \System\Text\Encoding
     */
    public static $ASCII;

    /**
     * @var \System\Text\Encoding
     */
    public static $Latin1;

    /**
     * @var int
     */
    public $CodePage;

    /**
     * @var \System\Text\Encoding
     */
    public static $Unicode;

    /**
     * @var \System\Text\Encoding
     */
    public static $BigEndianUnicode;

    /**
     * @var \System\Text\Encoding
     */
    public static $UTF7;

    /**
     * @var \System\Text\Encoding
     */
    public static $UTF8;

    /**
     * @var \System\Text\Encoding
     */
    public static $UTF32;

    /**
     * @method array Convert(\System\Text\Encoding $srcEncoding, \System\Text\Encoding $dstEncoding, array $bytes, int $index, int $count)
     * @method \System\Text\Encoding GetEncoding(int $codepage, \System\Text\EncoderFallback $encoderFallback, \System\Text\DecoderFallback $decoderFallback)
     * @method \System\Text\Encoding GetEncoding(string $name)
     * @method \System\Text\Encoding GetEncoding(string $name, \System\Text\EncoderFallback $encoderFallback, \System\Text\DecoderFallback $decoderFallback)
     * @method int GetByteCount(string $s)
     * @method int GetByteCount(array $chars, int $index, int $count)
     * @method int GetByteCount(string $s, int $index, int $count)
     * @method array GetBytes(array $chars, int $index, int $count)
     * @method int GetBytes(array $chars, int $charIndex, int $charCount, array $bytes, int $byteIndex)
     * @method array GetBytes(string $s)
     * @method array GetBytes(string $s, int $index, int $count)
     * @method int GetBytes(string $s, int $charIndex, int $charCount, array $bytes, int $byteIndex)
     * @method int GetCharCount(array $bytes, int $index, int $count)
     * @method array GetChars(array $bytes, int $index, int $count)
     * @method int GetChars(array $bytes, int $byteIndex, int $byteCount, array $chars, int $charIndex)
     * @method bool IsAlwaysNormalized(\System\Text\NormalizationForm $form)
     * @method string GetString(array $bytes, int $index, int $count)
     */
    /**
     * @param \System\Text\Encoding $srcEncoding
     * @param \System\Text\Encoding $dstEncoding
     * @param array $bytes
     * @return array
     */
    public static function Convert($srcEncoding, $dstEncoding, $bytes) {}

    /**
     * @param \System\Text\EncodingProvider $provider
     * @return void
     */
    public static function RegisterProvider($provider) {}

    /**
     * @param int $codepage
     * @return \System\Text\Encoding
     */
    public static function GetEncoding($codepage) {}

    /**
     * @return array
     */
    public static function GetEncodings() {}

    /**
     * @return array
     */
    public function GetPreamble() {}

    /**
     * @return \System\Object
     */
    public function Clone() {}

    /**
     * @param array $chars
     * @return int
     */
    public function GetByteCount($chars) {}

    /**
     * @param array $chars
     * @return array
     */
    public function GetBytes($chars) {}

    /**
     * @param array $bytes
     * @return int
     */
    public function GetCharCount($bytes) {}

    /**
     * @param array $bytes
     * @return array
     */
    public function GetChars($bytes) {}

    /**
     * @return bool
     */
    public function IsAlwaysNormalized() {}

    /**
     * @return \System\Text\Decoder
     */
    public function GetDecoder() {}

    /**
     * @return \System\Text\Encoder
     */
    public function GetEncoder() {}

    /**
     * @param int $charCount
     * @return int
     */
    public function GetMaxByteCount($charCount) {}

    /**
     * @param int $byteCount
     * @return int
     */
    public function GetMaxCharCount($byteCount) {}

    /**
     * @param array $bytes
     * @return string
     */
    public function GetString($bytes) {}

    /**
     * @param \System\Object $value
     * @return bool
     */
    public function Equals($value) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

    /**
     * @param \System\IO\Stream $innerStream
     * @param \System\Text\Encoding $innerStreamEncoding
     * @param \System\Text\Encoding $outerStreamEncoding
     * @param bool $leaveOpen
     * @return \System\IO\Stream
     */
    public static function CreateTranscodingStream($innerStream, $innerStreamEncoding, $outerStreamEncoding, $leaveOpen = null) {}

}
