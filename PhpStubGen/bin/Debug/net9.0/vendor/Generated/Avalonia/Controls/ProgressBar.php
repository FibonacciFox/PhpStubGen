<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.ProgressBar
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A control used to indicate the progress of an operation.
 */
class ProgressBar extends \Avalonia\Controls\Primitives\RangeBase
{
    /**
     * @var float
     * Gets the overall percentage complete of the progress
     */
    public $Percentage;

    /**
     * @var \Avalonia\Controls\ProgressBar\ProgressBarTemplateSettings
     * Gets or sets the TemplateSettings for the .
     */
    public $TemplateSettings;

    /**
     * @var bool
     * Gets or sets a value indicating whether the progress bar shows the actual value or a generic, continues progress indicator (indeterminate state).
     */
    public $IsIndeterminate;

    /**
     * @var bool
     * Gets or sets a value indicating whether progress text will be shown.
     */
    public $ShowProgressText;

    /**
     * @var string
     * Gets or sets the format string applied to the internally calculated progress text before it is shown.
     */
    public $ProgressTextFormat;

    /**
     * @var \Avalonia\Layout\Orientation
     * Gets or sets the orientation of the .
     */
    public $Orientation;

}
