<?php
declare(strict_types=1);

namespace Pchp\Library;

/**
 * Stub generated from .NET type Pchp.Library.RegExpPosix.BracketExpression.PartType
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class PartType
{
    public const int Normal = 0;
    public const int NormalNoRangeNext = 1;
    public const int NormalBackslash = 2;
    public const int NormalBackslashNoRangeNext = 3;
    public const int CollatingElement = 4;
    public const int UnrolledCollatingElement = 5;
    public const int CharacterClass = 6;
    public const int UnrolledCharacterClass = 7;
    public const int WordBoundary = 8;
    public const int EquivalenceClass = 9;
    public const int UnrolledEquivalenceClass = 10;
    public const int Range = 11;
    public const int UnrolledRange = 12;
}
