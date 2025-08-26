<?php
declare(strict_types=1);

namespace Avalonia\Controls\Primitives;

/**
 * Stub generated from .NET type Avalonia.Controls.Primitives.TextSearch
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Allows to customize text searching in .
 */
abstract class TextSearch
{
    /**
     * Sets the value of the  attached property to a given .
     * @param \Avalonia\Controls\Control $control The control.
     * @param string $text The search text to set.
     * @return void
     */
    public static function SetText($control, $text) {}

    /**
     * Gets the value of the  attached property from a given .
     * @param \Avalonia\Controls\Control $control The control.
     * @return string The search text.
     */
    public static function GetText($control) {}

    /**
     * Sets the value of the  attached property to a given .
     * @param \Avalonia\Interactivity\Interactive $interactive The interactive element.
     * @param \Avalonia\Data\IBinding $value The search text binding to set.
     * @return void
     */
    public static function SetTextBinding($interactive, $value) {}

    /**
     * Gets the value of the  attached property from a given .
     * @param \Avalonia\Interactivity\Interactive $interactive The interactive element.
     * @return \Avalonia\Data\IBinding The search text binding.
     */
    public static function GetTextBinding($interactive) {}

}
