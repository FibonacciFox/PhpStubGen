<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.CandidateReason
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Indicates the reasons why a candidate (or set of candidate) symbols were not considered correct in SemanticInfo. Higher values take precedence over lower values, so if, for example, there a symbol with a given name that was inaccessible, and other with the wrong arity, only the inaccessible one would be reported in the SemanticInfo.
 */
class CandidateReason
{
    public const int None = 0;
    public const int NotATypeOrNamespace = 1;
    public const int NotAnEvent = 2;
    public const int NotAWithEventsMember = 3;
    public const int NotAnAttributeType = 4;
    public const int WrongArity = 5;
    public const int NotCreatable = 6;
    public const int NotReferencable = 7;
    public const int Inaccessible = 8;
    public const int NotAValue = 9;
    public const int NotAVariable = 10;
    public const int NotInvocable = 11;
    public const int StaticInstanceMismatch = 12;
    public const int OverloadResolutionFailure = 13;
    public const int LateBound = 14;
    public const int Ambiguous = 15;
    public const int MemberGroup = 16;
}
