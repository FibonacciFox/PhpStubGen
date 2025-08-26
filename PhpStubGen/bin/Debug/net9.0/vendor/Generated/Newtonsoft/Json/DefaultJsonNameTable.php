<?php
declare(strict_types=1);

namespace Newtonsoft\Json;

/**
 * Stub generated from .NET type Newtonsoft.Json.DefaultJsonNameTable
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The default JSON name table implementation.
 */
class DefaultJsonNameTable extends \Newtonsoft\Json\JsonNameTable
{
    /**
     * Gets a string containing the same characters as the specified range of characters in the given array.
     * @param array $key The character array containing the name to find.
     * @param int $start The zero-based index into the array specifying the first character of the name.
     * @param int $length The number of characters in the name.
     * @return string A string containing the same characters as the specified range of characters in the given array.
     */
    public function Get($key, $start, $length) {}

    /**
     * Adds the specified string into name table.
     * @param string $key The string to add.
     * @return string The resolved string.
     */
    public function Add($key) {}

}
