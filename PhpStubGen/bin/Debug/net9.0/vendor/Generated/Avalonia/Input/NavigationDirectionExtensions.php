<?php
declare(strict_types=1);

namespace Avalonia\Input;

/**
 * Stub generated from .NET type Avalonia.Input.NavigationDirectionExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class NavigationDirectionExtensions
{
    /**
     * Checks whether a  represents a tab movement.
     * @param \Avalonia\Input\NavigationDirection $direction The direction.
     * @return bool True if the direction represents a tab movement ( or ); otherwise false.
     */
    public static function IsTab($direction) {}

    /**
     * Checks whether a  represents a directional movement.
     * @param \Avalonia\Input\NavigationDirection $direction The direction.
     * @return bool True if the direction represents a directional movement (any value except and ); otherwise false.
     */
    public static function IsDirectional($direction) {}

}
