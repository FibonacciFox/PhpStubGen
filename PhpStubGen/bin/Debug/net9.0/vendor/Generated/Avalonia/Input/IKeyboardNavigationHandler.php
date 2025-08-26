<?php
declare(strict_types=1);

namespace Avalonia\Input;

/**
 * Stub generated from .NET type Avalonia.Input.IKeyboardNavigationHandler
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines the interface for classes that handle keyboard navigation for a window.
 */
interface IKeyboardNavigationHandler
{
    /**
     * Sets the owner of the keyboard navigation handler.
     * @param \Avalonia\Input\IInputRoot $owner The owner.
     * @return void
     */
    public function SetOwner($owner);

    /**
     * Moves the focus in the specified direction.
     * @param \Avalonia\Input\IInputElement $element The current element.
     * @param \Avalonia\Input\NavigationDirection $direction The direction to move.
     * @param \Avalonia\Input\KeyModifiers $keyModifiers Any key modifiers active at the time of focus.
     * @return void
     */
    public function Move($element, $direction, $keyModifiers = null);

}
