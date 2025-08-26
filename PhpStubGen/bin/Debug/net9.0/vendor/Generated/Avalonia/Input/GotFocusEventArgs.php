<?php
declare(strict_types=1);

namespace Avalonia\Input;

/**
 * Stub generated from .NET type Avalonia.Input.GotFocusEventArgs
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Holds arguments for a .
 */
class GotFocusEventArgs extends \Avalonia\Interactivity\RoutedEventArgs
{
    /**
     * @var \Avalonia\Input\NavigationMethod
     * Gets or sets a value indicating how the change in focus occurred.
     */
    public $NavigationMethod;

    /**
     * @var \Avalonia\Input\KeyModifiers
     * Gets or sets any key modifiers active at the time of focus.
     */
    public $KeyModifiers;

}
