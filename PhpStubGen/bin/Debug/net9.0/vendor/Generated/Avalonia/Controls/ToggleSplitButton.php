<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.ToggleSplitButton
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A button with primary and secondary parts that can each be pressed separately. The primary part behaves like a  with two states and the secondary part opens a flyout.
 */
class ToggleSplitButton extends \Avalonia\Controls\SplitButton
{
    /**
     * @var bool
     * Gets or sets a value indicating whether the  is checked.
     */
    public $IsChecked;

    /**
     * @var \Pchp\Core\ClrEvent
     * Raised when the  property value changes.
     * Use: $hook = $this->IsCheckedChanged->add(callable $callback);
     */
    public $IsCheckedChanged;

}
