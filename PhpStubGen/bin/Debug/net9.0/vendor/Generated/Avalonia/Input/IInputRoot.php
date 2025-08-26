<?php
declare(strict_types=1);

namespace Avalonia\Input;

/**
 * Stub generated from .NET type Avalonia.Input.IInputRoot
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines the interface for top-level input elements.
 */
interface IInputRoot extends \Avalonia\Input\IInputElement
{
    /**
     * @property \Avalonia\Input\IKeyboardNavigationHandler $KeyboardNavigationHandler Gets or sets the keyboard navigation handler.
     * @property \Avalonia\Input\IFocusManager $FocusManager Gets focus manager of the root.
     * @property \Avalonia\Platform\IPlatformSettings $PlatformSettings Represents a contract for accessing top-level platform-specific settings.
     * @property \Avalonia\Input\IInputElement $PointerOverElement Gets or sets the input element that the pointer is currently over.
     * @property bool $ShowAccessKeys Gets or sets a value indicating whether access keys are shown in the window.
     */
}
