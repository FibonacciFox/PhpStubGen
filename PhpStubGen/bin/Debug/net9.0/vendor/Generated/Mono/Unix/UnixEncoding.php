<?php
declare(strict_types=1);

namespace Mono\Unix;

/**
 * Stub generated from .NET type Mono.Unix.UnixEncoding
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class UnixEncoding extends \System\Text\Encoding
{
    /**
     * @method int GetByteCount(array $chars, int $index, int $count)
     * @method int GetBytes(array $chars, int $charIndex, int $charCount, array $bytes, int $byteIndex)
     * @method int GetBytes(string $s, int $charIndex, int $charCount, array $bytes, int $byteIndex)
     */
    /**
     * @param string $s
     * @return int
     */
    public function GetByteCount($s) {}

    /**
     * @param string $s
     * @return array
     */
    public function GetBytes($s) {}

    /**
     * @param array $bytes
     * @param int $index
     * @param int $count
     * @return int
     */
    public function GetCharCount($bytes, $index, $count) {}

    /**
     * @param array $bytes
     * @param int $byteIndex
     * @param int $byteCount
     * @param array $chars
     * @param int $charIndex
     * @return int
     */
    public function GetChars($bytes, $byteIndex, $byteCount, $chars, $charIndex) {}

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
     * @return \System\Text\Decoder
     */
    public function GetDecoder() {}

    /**
     * @return \System\Text\Encoder
     */
    public function GetEncoder() {}

    /**
     * @return array
     */
    public function GetPreamble() {}

    /**
     * @param \System\Object $value
     * @return bool
     */
    public function Equals($value) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

}
