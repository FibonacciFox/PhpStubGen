<?php
declare(strict_types=1);

namespace Avalonia\Media;

/**
 * Stub generated from .NET type Avalonia.Media.Rotate3DTransform
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Non-Affine 3D transformation for rotating a visual around a definable axis
 */
class Rotate3DTransform extends \Avalonia\Media\Transform
{
    /**
     * @var float
     * Sets the rotation around the X-Axis
     */
    public $AngleX;

    /**
     * @var float
     * Sets the rotation around the Y-Axis
     */
    public $AngleY;

    /**
     * @var float
     * Sets the rotation around the Z-Axis
     */
    public $AngleZ;

    /**
     * @var float
     * Moves the origin the X-Axis rotates around
     */
    public $CenterX;

    /**
     * @var float
     * Moves the origin the Y-Axis rotates around
     */
    public $CenterY;

    /**
     * @var float
     * Moves the origin the Z-Axis rotates around
     */
    public $CenterZ;

    /**
     * @var float
     * Affects the depth of the rotation effect
     */
    public $Depth;

    /**
     * @var \Avalonia\Matrix
     * Gets the transform's .
     */
    public $Value;

}
