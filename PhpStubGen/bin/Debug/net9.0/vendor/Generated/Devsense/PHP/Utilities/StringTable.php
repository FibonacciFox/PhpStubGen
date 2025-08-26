<?php
declare(strict_types=1);

namespace Devsense\PHP\Utilities;

/**
 * Stub generated from .NET type Devsense.PHP.Utilities.StringTable
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * This is basically a lossy cache of strings that is searchable by strings, string sub ranges, character array ranges or string-builder.
 */
class StringTable implements \Devsense\PHP\Text\IStringTable
{
    /**
     * @method string Add(array $chars, int $start, int $len)
     * @method string Add(string $chars, int $start, int $len)
     * @method string Add(\System\Text\StringBuilder $chars)
     * @method string Add(string $chars)
     * @method bool TextEquals(string $array, string $text, int $start, int $length)
     * @method bool TextEquals(string $array, array $text, int $start, int $length)
     */
    /**
     * @return \Devsense\PHP\Utilities\StringTable
     */
    public static function GetInstance() {}

    /**
     * @return void
     */
    public function Free() {}

    /**
     * @param \System\Char $chars
     * @return string
     */
    public function Add($chars) {}

    /**
     * @param \System\Text\StringBuilder $chars
     * @return string
     */
    public static function AddShared($chars) {}

    /**
     * @param string $array
     * @param \System\Text\StringBuilder $text
     * @return bool
     */
    public static function TextEquals($array, $text) {}

}
