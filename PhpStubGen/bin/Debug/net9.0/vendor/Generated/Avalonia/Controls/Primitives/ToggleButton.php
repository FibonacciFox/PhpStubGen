<?php
declare(strict_types=1);

namespace Avalonia\Controls\Primitives;

/**
 * Stub generated from .NET type Avalonia.Controls.Primitives.ToggleButton
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a control that a user can select (check) or clear (uncheck). Base class for controls that can switch states.
 */
class ToggleButton extends \Avalonia\Controls\Button
{
    /**
     * @var bool
     * Gets or sets a value that indicates whether the control supports three states.
     */
    public $IsThreeState;

    /**
     * @var \Pchp\Core\ClrEvent
     * Raised when a  is checked.
     * Use: $hook = $this->Checked->add(callable $callback);
     */
    public $Checked;

    /**
     * @var \Pchp\Core\ClrEvent
     * Raised when a  is unchecked.
     * Use: $hook = $this->Unchecked->add(callable $callback);
     */
    public $Unchecked;

    /**
     * @var \Pchp\Core\ClrEvent
     * Raised when a  is neither checked nor unchecked.
     * Use: $hook = $this->Indeterminate->add(callable $callback);
     */
    public $Indeterminate;

    /**
     * @var \Pchp\Core\ClrEvent
     * Raised when the  property value changes.
     * Use: $hook = $this->IsCheckedChanged->add(callable $callback);
     */
    public $IsCheckedChanged;

}
