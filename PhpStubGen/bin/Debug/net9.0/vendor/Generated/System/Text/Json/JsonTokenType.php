<?php
declare(strict_types=1);

namespace System\Text\Json;

/**
 * Stub generated from .NET type System.Text.Json.JsonTokenType
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines the various JSON tokens that make up a JSON text.
 */
class JsonTokenType
{
    public const int None = 0;
    public const int StartObject = 1;
    public const int EndObject = 2;
    public const int StartArray = 3;
    public const int EndArray = 4;
    public const int PropertyName = 5;
    public const int Comment = 6;
    public const int String = 7;
    public const int Number = 8;
    public const int True = 9;
    public const int False = 10;
    public const int Null = 11;
}
