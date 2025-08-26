<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.Viewbox
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Viewbox is used to scale single child to fit in the available space.
 */
class Viewbox extends \Avalonia\Controls\Control
{
    /**
     * @var \Avalonia\Media\Stretch
     * Gets or sets the stretch mode, which determines how child fits into the available space.
     */
    public $Stretch;

    /**
     * @var \Avalonia\Media\StretchDirection
     * Gets or sets a value controlling in what direction contents will be stretched.
     */
    public $StretchDirection;

    /**
     * @var \Avalonia\Controls\Control
     * Gets or sets the child of the Viewbox
     */
    public $Child;

}
