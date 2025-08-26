<?php
declare(strict_types=1);

namespace Pchp\Library;

/**
 * Stub generated from .NET type Pchp.Library.Strings.QuoteStyle
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Quote conversion options.
 */
class QuoteStyle
{
    public const int NoQuotes = 0;
    public const int Html401 = 0;
    public const int SingleQuotes = 1;
    public const int HtmlEntitiesDefault = 2;
    public const int DoubleQuotes = 2;
    public const int Compatible = 2;
    public const int BothQuotes = 3;
    public const int Ignore = 4;
    public const int Substitute = 8;
    public const int XML1 = 16;
    public const int XHTML = 32;
    public const int HTML5 = 48;
    public const int Disallowed = 128;
}
