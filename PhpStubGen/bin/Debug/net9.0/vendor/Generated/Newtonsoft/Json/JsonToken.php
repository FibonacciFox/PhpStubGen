<?php
declare(strict_types=1);

namespace Newtonsoft\Json;

/**
 * Stub generated from .NET type Newtonsoft.Json.JsonToken
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Specifies the type of JSON token.
 */
class JsonToken
{
    public const int None = 0;
    public const int StartObject = 1;
    public const int StartArray = 2;
    public const int StartConstructor = 3;
    public const int PropertyName = 4;
    public const int Comment = 5;
    public const int Raw = 6;
    public const int Integer = 7;
    public const int Float = 8;
    public const int String = 9;
    public const int Boolean = 10;
    public const int Null = 11;
    public const int Undefined = 12;
    public const int EndObject = 13;
    public const int EndArray = 14;
    public const int EndConstructor = 15;
    public const int Date = 16;
    public const int Bytes = 17;
}
