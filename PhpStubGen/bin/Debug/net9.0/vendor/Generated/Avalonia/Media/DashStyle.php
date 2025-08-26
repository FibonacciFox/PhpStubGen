<?php
declare(strict_types=1);

namespace Avalonia\Media;

/**
 * Stub generated from .NET type Avalonia.Media.DashStyle
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the sequence of dashes and gaps that will be applied by a .
 */
class DashStyle extends \Avalonia\Animation\Animatable implements \Avalonia\Media\IDashStyle
{
    /**
     * @var \Avalonia\Media\IDashStyle
     * Represents a dashed .
     */
    public static $Dash;

    /**
     * @var \Avalonia\Media\IDashStyle
     * Represents a dotted .
     */
    public static $Dot;

    /**
     * @var \Avalonia\Media\IDashStyle
     * Represents a dashed dotted .
     */
    public static $DashDot;

    /**
     * @var \Avalonia\Media\IDashStyle
     * Represents a dashed double dotted .
     */
    public static $DashDotDot;

    /**
     * @var float
     * Gets or sets how far in the dash sequence the stroke will start.
     */
    public $Offset;

    /**
     * Returns an immutable clone of the .
     * @return \Avalonia\Media\Immutable\ImmutableDashStyle
     */
    public function ToImmutable() {}

    /**
     * @return float
     */
    public function get_Offset() {}

}
