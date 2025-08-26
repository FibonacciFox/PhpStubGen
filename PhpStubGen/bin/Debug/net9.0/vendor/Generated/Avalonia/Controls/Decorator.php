<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.Decorator
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Base class for controls which decorate a single child control.
 */
class Decorator extends \Avalonia\Controls\Control
{
    /**
     * @var \Avalonia\Controls\Control
     * Gets or sets the decorated control.
     */
    public $Child;

    /**
     * @var \Avalonia\Thickness
     * Gets or sets the padding to place around the  control.
     */
    public $Padding;

}
