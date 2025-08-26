<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.IEventSymbol
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an event.
 */
interface IEventSymbol extends \Microsoft\CodeAnalysis\ISymbol
{
    /**
     * @property \Microsoft\CodeAnalysis\ITypeSymbol $Type The type of the event.
     * @property \Microsoft\CodeAnalysis\NullableAnnotation $NullableAnnotation The top-level nullability of the event.
     * @property bool $IsWindowsRuntimeEvent Returns true if the event is a WinRT type event.
     * @property \Microsoft\CodeAnalysis\IMethodSymbol $AddMethod The 'add' accessor of the event.  Null only in error scenarios.
     * @property \Microsoft\CodeAnalysis\IMethodSymbol $RemoveMethod The 'remove' accessor of the event.  Null only in error scenarios.
     * @property \Microsoft\CodeAnalysis\IMethodSymbol $RaiseMethod The 'raise' accessor of the event.  Null if there is no raise method.
     * @property \Microsoft\CodeAnalysis\IEventSymbol $OriginalDefinition The original definition of the event. If the event is constructed from another symbol by type substitution, OriginalDefinition gets the original symbol, as it was defined in source or metadata.
     * @property \Microsoft\CodeAnalysis\IEventSymbol $OverriddenEvent Returns the overridden event, or null.
     */
}
