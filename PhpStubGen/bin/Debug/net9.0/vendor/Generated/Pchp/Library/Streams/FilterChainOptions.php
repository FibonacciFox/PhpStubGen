<?php
declare(strict_types=1);

namespace Pchp\Library\Streams;

/**
 * Stub generated from .NET type Pchp.Library.Streams.FilterChainOptions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Indicates whether the filter is to be attached to the input/ouput filter-chain or both.
 */
class FilterChainOptions
{
    public const int Read = 1;
    public const int Write = 2;
    public const int ReadWrite = 3;
    public const int Head = 16;
    public const int Tail = 32;
}
