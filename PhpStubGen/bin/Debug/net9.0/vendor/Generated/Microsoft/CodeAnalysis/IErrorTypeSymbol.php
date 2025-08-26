<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.IErrorTypeSymbol
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * An IErrorTypeSymbol is used when the compiler cannot determine a symbol object to return because of an error. For example, if a field is declared "Goo x;", and the type "Goo" cannot be found, an IErrorTypeSymbol is returned when asking the field "x" what it's type is.
 */
interface IErrorTypeSymbol extends \Microsoft\CodeAnalysis\INamedTypeSymbol
{
    /**
     * @property \Microsoft\CodeAnalysis\CandidateReason $CandidateReason If CandidateSymbols returns one or more symbols, returns the reason that those symbols were not chosen. Otherwise, returns None.
     */
}
