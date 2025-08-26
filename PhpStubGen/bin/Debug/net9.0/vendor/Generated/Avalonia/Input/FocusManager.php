<?php
declare(strict_types=1);

namespace Avalonia\Input;

/**
 * Stub generated from .NET type Avalonia.Input.FocusManager
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Manages focus for the application.
 */
class FocusManager implements \Avalonia\Input\IFocusManager
{
    /**
     * @method \Avalonia\Input\IInputElement GetFocusedElement(\Avalonia\Input\IFocusScope $scope)
     */
    /**
     * Gets the currently focused .
     * @return \Avalonia\Input\IInputElement
     */
    public function GetFocusedElement() {}

    /**
     * Focuses a control.
     * @param \Avalonia\Input\IInputElement $control The control to focus.
     * @param \Avalonia\Input\NavigationMethod $method The method by which focus was changed.
     * @param \Avalonia\Input\KeyModifiers $keyModifiers Any key modifiers active at the time of focus.
     * @return bool
     */
    public function Focus($control, $method = null, $keyModifiers = null) {}

    /**
     * @return void
     */
    public function ClearFocus() {}

    /**
     * @param \Avalonia\Input\IInputElement $removedElement
     * @param \Avalonia\Visual $oldParent
     * @return void
     */
    public function ClearFocusOnElementRemoved($removedElement, $oldParent) {}

    /**
     * Notifies the focus manager of a change in focus scope.
     * @param \Avalonia\Input\IFocusScope $scope The new focus scope.
     * @return void
     */
    public function SetFocusScope($scope) {}

    /**
     * @param \Avalonia\Input\IFocusScope $scope
     * @return void
     */
    public function RemoveFocusRoot($scope) {}

    /**
     * @param \Avalonia\Input\IInputElement $e
     * @return bool
     */
    public static function GetIsFocusScope($e) {}

}
