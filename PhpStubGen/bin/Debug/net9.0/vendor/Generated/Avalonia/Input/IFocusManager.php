<?php
declare(strict_types=1);

namespace Avalonia\Input;

/**
 * Stub generated from .NET type Avalonia.Input.IFocusManager
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Manages focus for the application.
 */
interface IFocusManager
{
    /**
     * Gets the currently focused .
     * @return \Avalonia\Input\IInputElement
     */
    public function GetFocusedElement();

    /**
     * Clears currently focused element.
     * @return void
     */
    public function ClearFocus();

}
