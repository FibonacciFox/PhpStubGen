<?php
declare(strict_types=1);

namespace Avalonia\Input;

/**
 * Stub generated from .NET type Avalonia.Input.KeyboardNavigationHandler
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Handles keyboard navigation for a window.
 */
class KeyboardNavigationHandler implements \Avalonia\Input\IKeyboardNavigationHandler
{
    /**
     * Sets the owner of the keyboard navigation handler.
     * @param \Avalonia\Input\IInputRoot $owner The owner.
     * @return void
     */
    public function SetOwner($owner) {}

    /**
     * Gets the next control in the specified navigation direction.
     * @param \Avalonia\Input\IInputElement $element The element.
     * @param \Avalonia\Input\NavigationDirection $direction The navigation direction.
     * @return \Avalonia\Input\IInputElement The next element in the specified direction, or null if was the last in the requested direction.
     */
    public static function GetNext($element, $direction) {}

    /**
     * Moves the focus in the specified direction.
     * @param \Avalonia\Input\IInputElement $element The current element.
     * @param \Avalonia\Input\NavigationDirection $direction The direction to move.
     * @param \Avalonia\Input\KeyModifiers $keyModifiers Any key modifiers active at the time of focus.
     * @return void
     */
    public function Move($element, $direction, $keyModifiers = null) {}

}
