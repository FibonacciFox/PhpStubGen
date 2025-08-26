<?php
declare(strict_types=1);

namespace Pchp\Library;

/**
 * Stub generated from .NET type Pchp.Library.Filter.FilterFlag
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class FilterFlag
{
    public const int NONE = 0;
    public const int ALLOW_OCTAL = 1;
    public const int ALLOW_HEX = 2;
    public const int STRIP_LOW = 4;
    public const int STRIP_HIGH = 8;
    public const int ENCODE_LOW = 16;
    public const int ENCODE_HIGH = 32;
    public const int ENCODE_AMP = 64;
    public const int NO_ENCODE_QUOTES = 128;
    public const int EMPTY_STRING_NULL = 256;
    public const int STRIP_BACKTICK = 512;
    public const int ALLOW_FRACTION = 4096;
    public const int ALLOW_THOUSAND = 8192;
    public const int ALLOW_SCIENTIFIC = 16384;
    public const int SCHEME_REQUIRED = 65536;
    public const int HOST_REQUIRED = 131072;
    public const int PATH_REQUIRED = 262144;
    public const int QUERY_REQUIRED = 524288;
    public const int IPV4 = 1048576;
    public const int HOSTNAME = 1048576;
    public const int EMAIL_UNICODE = 1048576;
    public const int IPV6 = 2097152;
    public const int NO_RES_RANGE = 4194304;
    public const int NO_PRIV_RANGE = 8388608;
}
