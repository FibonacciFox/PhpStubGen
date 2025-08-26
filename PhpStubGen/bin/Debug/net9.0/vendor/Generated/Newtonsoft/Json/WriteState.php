<?php
declare(strict_types=1);

namespace Newtonsoft\Json;

/**
 * Stub generated from .NET type Newtonsoft.Json.WriteState
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Specifies the state of the .
 */
class WriteState
{
    public const int Error = 0;
    public const int Closed = 1;
    public const int Object = 2;
    public const int Array = 3;
    public const int Constructor = 4;
    public const int Property = 5;
    public const int Start = 6;
}
