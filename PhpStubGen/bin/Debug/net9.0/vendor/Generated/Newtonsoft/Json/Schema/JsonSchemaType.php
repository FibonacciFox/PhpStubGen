<?php
declare(strict_types=1);

namespace Newtonsoft\Json\Schema;

/**
 * Stub generated from .NET type Newtonsoft.Json.Schema.JsonSchemaType
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The value types allowed by the .  JSON Schema validation has been moved to its own package. See https://www.newtonsoft.com/jsonschema for more details.
 */
class JsonSchemaType
{
    public const int None = 0;
    public const int String = 1;
    public const int Float = 2;
    public const int Integer = 4;
    public const int Boolean = 8;
    public const int Object = 16;
    public const int Array = 32;
    public const int Null = 64;
    public const int Any = 127;
}
