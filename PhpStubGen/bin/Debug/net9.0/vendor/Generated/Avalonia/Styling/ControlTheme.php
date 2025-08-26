<?php
declare(strict_types=1);

namespace Avalonia\Styling;

/**
 * Stub generated from .NET type Avalonia.Styling.ControlTheme
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines a switchable theme for a control.
 */
class ControlTheme extends \Avalonia\Styling\StyleBase
{
    /**
     * @var \System\Type
     * Gets or sets the type for which this control theme is intended.
     */
    public $TargetType;

    /**
     * @var \Avalonia\Styling\ControlTheme
     * Gets or sets a control theme that is the basis of the current theme.
     */
    public $BasedOn;

    /**
     * @return string
     */
    public function ToString() {}

}
