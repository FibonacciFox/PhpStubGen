<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.DockPanel
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A panel which arranges its children at the top, bottom, left, right or center.
 */
class DockPanel extends \Avalonia\Controls\Panel
{
    /**
     * @var bool
     * Gets or sets a value which indicates whether the last child of the fills the remaining space in the panel.
     */
    public $LastChildFill;

    /**
     * @var float
     * Gets or sets the horizontal distance between the child objects.
     */
    public $HorizontalSpacing;

    /**
     * @var float
     * Gets or sets the vertical distance between the child objects.
     */
    public $VerticalSpacing;

    /**
     * Gets the value of the Dock attached property on the specified control.
     * @param \Avalonia\Controls\Control $control The control.
     * @return \Avalonia\Controls\Dock The Dock attached property.
     */
    public static function GetDock($control) {}

    /**
     * Sets the value of the Dock attached property on the specified control.
     * @param \Avalonia\Controls\Control $control The control.
     * @param \Avalonia\Controls\Dock $value The value of the Dock property.
     * @return void
     */
    public static function SetDock($control, $value) {}

}
