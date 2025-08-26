<?php
declare(strict_types=1);

namespace System\Text\Json;

/**
 * Stub generated from .NET type System.Text.Json.JsonNamingPolicy
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Determines the naming policy used to convert a string-based name to another format, such as a camel-casing format.
 */
abstract class JsonNamingPolicy
{
    /**
     * @var \System\Text\Json\JsonNamingPolicy
     * Gets the naming policy for camel-casing.
     */
    public static $CamelCase;

    /**
     * @var \System\Text\Json\JsonNamingPolicy
     */
    public static $SnakeCaseLower;

    /**
     * @var \System\Text\Json\JsonNamingPolicy
     */
    public static $SnakeCaseUpper;

    /**
     * @var \System\Text\Json\JsonNamingPolicy
     */
    public static $KebabCaseLower;

    /**
     * @var \System\Text\Json\JsonNamingPolicy
     */
    public static $KebabCaseUpper;

    /**
     * When overridden in a derived class, converts the specified name according to the policy.
     * @param string $name The name to convert.
     * @return string The converted name.
     */
    public function ConvertName($name) {}

}
