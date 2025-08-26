<?php
declare(strict_types=1);

namespace Avalonia\Rendering\Composition;

/**
 * Stub generated from .NET type Avalonia.Rendering.Composition.CompositionVisual
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The base visual object in the composition visual hierarchy.
 */
abstract class CompositionVisual extends \Avalonia\Rendering\Composition\CompositionObject
{
    /**
     * @var \Avalonia\Media\IBrush
     */
    public $OpacityMask;

    /**
     * @var bool
     */
    public $Visible;

    /**
     * @var float
     */
    public $Opacity;

    /**
     * @var bool
     */
    public $ClipToBounds;

    /**
     * @var \Avalonia\Vector3D
     */
    public $Offset;

    /**
     * @var \Avalonia\Vector
     */
    public $Size;

    /**
     * @var \Avalonia\Vector
     */
    public $AnchorPoint;

    /**
     * @var \Avalonia\Vector3D
     */
    public $CenterPoint;

    /**
     * @var float
     */
    public $RotationAngle;

    /**
     * @var \System\Numerics\Quaternion
     */
    public $Orientation;

    /**
     * @var \Avalonia\Vector3D
     */
    public $Scale;

    /**
     * @var \Avalonia\Media\RenderOptions
     */
    public $RenderOptions;

}
