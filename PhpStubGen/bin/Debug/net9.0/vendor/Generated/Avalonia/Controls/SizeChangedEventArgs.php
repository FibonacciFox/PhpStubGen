<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.SizeChangedEventArgs
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides data specific to a SizeChanged event.
 */
class SizeChangedEventArgs extends \Avalonia\Interactivity\RoutedEventArgs
{
    /**
     * @var bool
     * Gets a value indicating whether the height of the new size is considered different than the previous size height.
     */
    public $HeightChanged;

    /**
     * @var \Avalonia\Size
     * Gets the new size (or bounds) of the object.
     */
    public $NewSize;

    /**
     * @var \Avalonia\Size
     * Gets the previous size (or bounds) of the object.
     */
    public $PreviousSize;

    /**
     * @var bool
     * Gets a value indicating whether the width of the new size is considered different than the previous size width.
     */
    public $WidthChanged;

}
