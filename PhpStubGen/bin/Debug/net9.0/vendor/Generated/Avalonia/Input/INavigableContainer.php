<?php
declare(strict_types=1);

namespace Avalonia\Input;

/**
 * Stub generated from .NET type Avalonia.Input.INavigableContainer
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines a container in which the child controls can be navigated by keyboard.
 */
interface INavigableContainer
{
    /**
     * Gets the next control in the specified direction.
     * @param \Avalonia\Input\NavigationDirection $direction The movement direction.
     * @param \Avalonia\Input\IInputElement $from The control from which movement begins.
     * @param bool $wrap Whether to wrap around when the first or last item is reached.
     * @return \Avalonia\Input\IInputElement The control.
     */
    public function GetControl($direction, $from, $wrap);

}
