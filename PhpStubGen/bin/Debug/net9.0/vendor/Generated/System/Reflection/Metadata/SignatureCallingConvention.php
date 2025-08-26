<?php
declare(strict_types=1);

namespace System\Reflection\Metadata;

/**
 * Stub generated from .NET type System.Reflection.Metadata.SignatureCallingConvention
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Specifies how arguments in a given signature are passed from the caller to the callee. The underlying values of the fields in this type correspond to the representation in the leading signature byte represented by a  structure.
 */
class SignatureCallingConvention
{
    public const int Default = 0;
    public const int CDecl = 1;
    public const int StdCall = 2;
    public const int ThisCall = 3;
    public const int FastCall = 4;
    public const int VarArgs = 5;
    public const int Unmanaged = 9;
}
