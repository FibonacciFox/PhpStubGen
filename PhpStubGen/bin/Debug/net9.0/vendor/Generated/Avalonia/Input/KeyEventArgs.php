<?php
declare(strict_types=1);

namespace Avalonia\Input;

/**
 * Stub generated from .NET type Avalonia.Input.KeyEventArgs
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides information specific to a keyboard event.
 */
class KeyEventArgs extends \Avalonia\Interactivity\RoutedEventArgs
{
    /**
     * @var \Avalonia\Input\Key
     * Gets the virtual-key for the associated event. A given physical key can result in different virtual keys depending on the current keyboard layout. This is the key that is generally referred to when creating keyboard shortcuts.  For example, when pressing the key located at the Z position on standard US English QWERTY keyboard, this property returns: -  for an English (QWERTY) layout -  for a French (AZERTY) layout -  for a German (QWERTZ) layout -  for a Russian (JCUKEN) layout
     */
    public $Key;

    /**
     * @var \Avalonia\Input\KeyModifiers
     * Gets the key modifiers for the associated event.
     */
    public $KeyModifiers;

    /**
     * @var \Avalonia\Input\PhysicalKey
     * Gets the physical key for the associated event.  This value is independent of the current keyboard layout and usually correspond to the key printed on a standard US English QWERTY keyboard.
     */
    public $PhysicalKey;

    /**
     * @var string
     * Gets the unicode symbol of the key, or null if none is applicable.  For example, when pressing the key located at the Z position on standard US English QWERTY keyboard, this property returns: - z for an English (QWERTY) layout - w for a French (AZERTY) layout - y for a German (QWERTZ) layout - я for a Russian (JCUKEN) layout
     */
    public $KeySymbol;

    /**
     * @var \Avalonia\Input\KeyDeviceType
     * Type of the device that fire the event
     */
    public $KeyDeviceType;

}
