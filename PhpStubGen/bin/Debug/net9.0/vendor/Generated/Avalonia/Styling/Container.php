<?php
declare(strict_types=1);

namespace Avalonia\Styling;

/**
 * Stub generated from .NET type Avalonia.Styling.Container
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class Container
{
    /**
     * Gets the value of the Container.Name attached property.
     * @param \Avalonia\Layout\Layoutable $layoutable The layoutable to read the value from.
     * @return string The container name of the layoutable
     */
    public static function GetName($layoutable) {}

    /**
     * Sets the value of the Container.Name attached property.
     * @param \Avalonia\Layout\Layoutable $layoutable The layoutable to set the value on.
     * @param string $name The container name.
     * @return void
     */
    public static function SetName($layoutable, $name) {}

    /**
     * Gets the value of the Container.Sizing attached property.
     * @param \Avalonia\Layout\Layoutable $layoutable The layoutable to read the value from.
     * @return \Avalonia\Styling\ContainerSizing The container sizing mode of the layoutable
     */
    public static function GetSizing($layoutable) {}

    /**
     * Sets the value of the Container.Name attached property.
     * @param \Avalonia\Layout\Layoutable $layoutable The layoutable to set the value on.
     * @param \Avalonia\Styling\ContainerSizing $sizing The container sizing mode.
     * @return void
     */
    public static function SetSizing($layoutable, $sizing) {}

}
