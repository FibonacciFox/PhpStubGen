<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.FormalParam.Flags
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class Flags
{
    public const int Default = 0;
    public const int IsByRef = 1;
    public const int IsOut = 2;
    public const int IsVariadic = 4;
    public const int IsConstructorPropertyPublic = 8;
    public const int IsConstructorPropertyPrivate = 16;
    public const int IsConstructorPropertyProtected = 32;
    public const int IsConstructorPropertyReadOnly = 64;
    public const int IsConstructorPropertyMask = 120;
}
