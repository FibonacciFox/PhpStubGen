<?php
declare(strict_types=1);

namespace Avalonia\Rendering\Composition\Animations;

/**
 * Stub generated from .NET type Avalonia.Rendering.Composition.Animations.CompositionAnimation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * This is the base class for ExpressionAnimation and KeyFrameAnimation.
 */
abstract class CompositionAnimation extends \Avalonia\Rendering\Composition\CompositionObject implements \Avalonia\Rendering\Composition\Animations\ICompositionAnimationBase
{
    /**
     * @var string
     */
    public $Target;

    /**
     * Clears all of the parameters of the animation.
     * @return void
     */
    public function ClearAllParameters() {}

    /**
     * Clears a parameter from the animation.
     * @param string $key
     * @return void
     */
    public function ClearParameter($key) {}

    /**
     * @param string $key
     * @param \Avalonia\Media\Color $value
     * @return void
     */
    public function SetColorParameter($key, $value) {}

    /**
     * @param string $key
     * @param \System\Numerics\Matrix3x2 $value
     * @return void
     */
    public function SetMatrix3x2Parameter($key, $value) {}

    /**
     * @param string $key
     * @param \System\Numerics\Matrix4x4 $value
     * @return void
     */
    public function SetMatrix4x4Parameter($key, $value) {}

    /**
     * @param string $key
     * @param \System\Numerics\Quaternion $value
     * @return void
     */
    public function SetQuaternionParameter($key, $value) {}

    /**
     * @param string $key
     * @param \Avalonia\Rendering\Composition\CompositionObject $compositionObject
     * @return void
     */
    public function SetReferenceParameter($key, $compositionObject) {}

    /**
     * @param string $key
     * @param float $value
     * @return void
     */
    public function SetScalarParameter($key, $value) {}

    /**
     * @param string $key
     * @param \System\Numerics\Vector2 $value
     * @return void
     */
    public function SetVector2Parameter($key, $value) {}

    /**
     * @param string $key
     * @param \System\Numerics\Vector3 $value
     * @return void
     */
    public function SetVector3Parameter($key, $value) {}

    /**
     * @param string $key
     * @param \System\Numerics\Vector4 $value
     * @return void
     */
    public function SetVector4Parameter($key, $value) {}

}
