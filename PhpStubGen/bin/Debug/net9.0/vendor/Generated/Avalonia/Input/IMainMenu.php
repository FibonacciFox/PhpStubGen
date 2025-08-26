<?php
declare(strict_types=1);

namespace Avalonia\Input;

/**
 * Stub generated from .NET type Avalonia.Input.IMainMenu
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines the interface for a window's main menu.
 */
interface IMainMenu
{
    /**
     * @property bool $IsOpen Gets a value indicating whether the menu is open.
     * @property \Pchp\Core\ClrEvent $Closed Occurs when the main menu closes.
     */
    /**
     * Closes the menu.
     * @return void
     */
    public function Close();

    /**
     * Opens the menu in response to the Alt/F10 key.
     * @return void
     */
    public function Open();

}
