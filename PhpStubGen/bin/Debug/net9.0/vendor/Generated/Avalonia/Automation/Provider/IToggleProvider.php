<?php
declare(strict_types=1);

namespace Avalonia\Automation\Provider;

/**
 * Stub generated from .NET type Avalonia.Automation.Provider.IToggleProvider
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Exposes methods and properties to support UI Automation client access to controls that can cycle through a set of states and maintain a particular state.
 */
interface IToggleProvider
{
    /**
     * @property \Avalonia\Automation\Provider\ToggleState $ToggleState Gets the toggle state of the control.
     */
    /**
     * Cycles through the toggle states of a control.
     * @return void
     */
    public function Toggle();

}
