<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.RepeatButton
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a control that raises its  event repeatedly when it is pressed and held.
 */
class RepeatButton extends \Avalonia\Controls\Button
{
    /**
     * @var int
     * Gets or sets the amount of time, in milliseconds, of repeating clicks.
     */
    public $Interval;

    /**
     * @var int
     * Gets or sets the amount of time, in milliseconds, to wait before repeating begins.
     */
    public $Delay;

}
