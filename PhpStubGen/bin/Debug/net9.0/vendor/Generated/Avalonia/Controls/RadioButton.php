<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.RadioButton
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a button that allows a user to select a single option from a group of options.
 */
class RadioButton extends \Avalonia\Controls\Primitives\ToggleButton implements \Avalonia\Controls\IRadioButton
{
    /**
     * @var string
     * Gets or sets the name that specifies which RadioButton controls are mutually exclusive.
     */
    public $GroupName;

    /**
     * @return string
     */
    public function get_GroupName() {}

    /**
     * @return \Avalonia\Controls\MenuItemToggleType
     */
    public function get_ToggleType() {}

    /**
     * @return bool
     */
    public function get_IsChecked() {}

    /**
     * @param bool $value
     * @return void
     */
    public function set_IsChecked($value) {}

}
