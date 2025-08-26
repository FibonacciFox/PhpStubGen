<?php
declare(strict_types=1);

namespace Avalonia\Rendering\Composition\Animations;

/**
 * Stub generated from .NET type Avalonia.Rendering.Composition.Animations.ImplicitAnimationCollection
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A collection of animations triggered when a condition is met.
 */
class ImplicitAnimationCollection extends \Avalonia\Rendering\Composition\CompositionObject
{
    /**
     * @var int
     */
    public $Count;

    /**
     * @var int
     */
    public $Size;

    /**
     * @return void
     */
    public function Clear() {}

    /**
     * @param string $key
     * @param \Avalonia\Rendering\Composition\Animations\ICompositionAnimationBase $value
     * @return void
     */
    public function Add($key, $value) {}

    /**
     * @param string $key
     * @return bool
     */
    public function ContainsKey($key) {}

    /**
     * @param string $key
     * @return bool
     */
    public function Remove($key) {}

    /**
     * @param string $key
     * @return bool
     */
    public function HasKey($key) {}

    /**
     * @param string $key
     * @param \Avalonia\Rendering\Composition\Animations\ICompositionAnimationBase $animation
     * @return void
     */
    public function Insert($key, $animation) {}

    /**
     * @param string $key
     * @return \Avalonia\Rendering\Composition\Animations\ICompositionAnimationBase
     */
    public function Lookup($key) {}

}
