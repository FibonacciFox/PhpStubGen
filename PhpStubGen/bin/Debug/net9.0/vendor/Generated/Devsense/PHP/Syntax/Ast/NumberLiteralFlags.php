<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.NumberLiteralFlags
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class NumberLiteralFlags
{
    public const int Default = 0;
    public const int FloatingPointNumber = 1;
    public const int Binary = 2;
    public const int Octal = 4;
    public const int OctalExplicit = 12;
    public const int Hexadecimal = 16;
    public const int HasUnderscores = 32;
    public const int HasExp = 64;
}
