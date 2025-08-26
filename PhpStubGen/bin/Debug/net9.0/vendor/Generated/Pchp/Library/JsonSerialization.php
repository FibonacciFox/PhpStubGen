<?php
declare(strict_types=1);

namespace Pchp\Library;

/**
 * Stub generated from .NET type Pchp.Library.JsonSerialization
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class JsonSerialization
{
    /**
     * Returns the JSON representation of a value.
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\PhpValue $value The value being encoded. Can be any type except a . All string data must be UTF-8 encoded.
     * @param \Pchp\Library\JsonSerialization\JsonEncodeOptions $options
     * @param int $depth Set the maximum depth. Must be greater than zero.
     * @return string
     */
    public static function json_encode($ctx, $value, $options = null, $depth = null) {}

    /**
     * Takes a JSON encoded string and converts it into a PHP variable.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param \Pchp\Core\PhpString $json
     * @param bool $assoc When TRUE, returned objects will be converted into associative arrays.
     * @param int $depth User specified recursion depth.
     * @param \Pchp\Library\JsonSerialization\JsonDecodeOptions $options
     * @return \Pchp\Core\PhpValue Returns the value encoded in json in appropriate PHP type. Values true, false and null are returned as TRUE, FALSE and NULL respectively. NULL is returned if the json cannot be decoded or if the encoded data is deeper than the recursion limit.
     */
    public static function json_decode($ctx, $json, $assoc = null, $depth = null, $options = null) {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @return int
     */
    public static function json_last_error($ctx) {}

    /**
     * Returns the error string of the last  or  call.
     * @param \Pchp\Core\Context $ctx
     * @return string
     */
    public static function json_last_error_msg($ctx) {}

}
