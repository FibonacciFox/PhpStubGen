<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.VirtualizingPanel
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Base class for panels that can be used to virtualize items for an .
 */
abstract class VirtualizingPanel extends \Avalonia\Controls\Panel implements \Avalonia\Input\INavigableContainer
{
    /**
     * @var \Avalonia\Controls\Generators\ItemContainerGenerator
     * Gets the  for this .
     */
    public $ItemContainerGenerator;

    /**
     * Gets the next control in the specified direction.
     * @param \Avalonia\Input\NavigationDirection $direction The movement direction.
     * @param \Avalonia\Input\IInputElement $from The control from which movement begins.
     * @param bool $wrap Whether to wrap around when the first or last item is reached.
     * @return \Avalonia\Input\IInputElement The control.
     */
    public function GetControl($direction, $from, $wrap) {}

}
