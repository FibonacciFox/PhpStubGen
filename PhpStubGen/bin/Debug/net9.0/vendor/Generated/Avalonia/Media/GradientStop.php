<?php
declare(strict_types=1);

namespace Avalonia\Media;

/**
 * Stub generated from .NET type Avalonia.Media.GradientStop
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Describes the location and color of a transition point in a gradient.
 */
class GradientStop extends \Avalonia\AvaloniaObject implements \Avalonia\Media\IGradientStop
{
    /**
     * @var float
     */
    public $Offset;

    /**
     * @var \Avalonia\Media\Color
     */
    public $Color;

    /**
     * @return \Avalonia\Media\Color
     */
    public function get_Color() {}

    /**
     * @return float
     */
    public function get_Offset() {}

}
