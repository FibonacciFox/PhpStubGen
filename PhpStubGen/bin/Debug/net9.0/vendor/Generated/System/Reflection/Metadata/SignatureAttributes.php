<?php
declare(strict_types=1);

namespace System\Reflection\Metadata;

/**
 * Stub generated from .NET type System.Reflection.Metadata.SignatureAttributes
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Specifies additional flags that can be applied to method signatures. The underlying values of the fields in this type correspond to the representation in the leading signature byte represented by a  structure.
 */
class SignatureAttributes
{
    public const int None = 0;
    public const int Generic = 16;
    public const int Instance = 32;
    public const int ExplicitThis = 64;
}
