<?php
declare(strict_types=1);

namespace Avalonia\Media;

/**
 * Stub generated from .NET type Avalonia.Media.RotateTransform
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Rotates an .
 */
class RotateTransform extends \Avalonia\Media\Transform
{
    /**
     * @var float
     * Gets or sets the angle of rotation, in degrees.
     */
    public $Angle;

    /**
     * @var float
     * Gets or sets the x-coordinate of the rotation center point. The default is 0.
     */
    public $CenterX;

    /**
     * @var float
     * Gets or sets the y-coordinate of the rotation center point. The default is 0.
     */
    public $CenterY;

    /**
     * @var \Avalonia\Matrix
     * Gets the transform's .
     */
    public $Value;

}
