<?php
declare(strict_types=1);

namespace Avalonia\Diagnostics;

/**
 * Stub generated from .NET type Avalonia.Diagnostics.AvaloniaObjectExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines diagnostic extensions on s.
 */
abstract class AvaloniaObjectExtensions
{
    /**
     * Gets a diagnostic for a  on a .
     * @param \Avalonia\AvaloniaObject $o The object.
     * @param \Avalonia\AvaloniaProperty $property The property.
     * @return \Avalonia\Diagnostics\AvaloniaPropertyValue A  that can be used to diagnose the state of the property on the object.
     */
    public static function GetDiagnostic($o, $property) {}

    /**
     * Gets a value store diagnostics for a .
     * @param \Avalonia\AvaloniaObject $avaloniaObject The avalonia object.
     * @return \Avalonia\Diagnostics\ValueStoreDiagnostic
     */
    public static function GetValueStoreDiagnostic($avaloniaObject) {}

}
