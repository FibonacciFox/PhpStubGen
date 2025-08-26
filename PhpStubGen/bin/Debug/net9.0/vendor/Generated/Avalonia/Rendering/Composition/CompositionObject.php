<?php
declare(strict_types=1);

namespace Avalonia\Rendering\Composition;

/**
 * Stub generated from .NET type Avalonia.Rendering.Composition.CompositionObject
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Base class of the composition API representing a node in the visual tree structure. Composition objects are the visual tree structure on which all other features of the composition API use and build on. The API allows developers to define and create one or many  objects each representing a single node in a Visual tree.
 */
abstract class CompositionObject implements \Avalonia\Rendering\Composition\ICompositorSerializable
{
    /**
     * @var \Avalonia\Rendering\Composition\Animations\ImplicitAnimationCollection
     * The collection of implicit animations attached to this object.
     */
    public $ImplicitAnimations;

    /**
     * @var \Avalonia\Rendering\Composition\Compositor
     * The associated Compositor
     */
    public $Compositor;

    /**
     * @var bool
     */
    public $IsDisposed;

    /**
     * Connects an animation with the specified property of the object and starts the animation.
     * @param string $propertyName
     * @param \Avalonia\Rendering\Composition\Animations\CompositionAnimation $animation
     * @return void
     */
    public function StartAnimation($propertyName, $animation) {}

    /**
     * Starts an animation group. The StartAnimationGroup method on CompositionObject lets you start CompositionAnimationGroup. All the animations in the group will be started at the same time on the object.
     * @param \Avalonia\Rendering\Composition\Animations\ICompositionAnimationBase $grp
     * @return void
     */
    public function StartAnimationGroup($grp) {}

    /**
     * @param \Avalonia\Rendering\Composition\Compositor $c
     * @return \Avalonia\Rendering\Composition\Server\SimpleServerObject
     */
    public function TryGetServer($c) {}

    /**
     * @param \Avalonia\Rendering\Composition\Compositor $c
     * @param \Avalonia\Rendering\Composition\Transport\BatchStreamWriter $writer
     * @return void
     */
    public function SerializeChanges($c, $writer) {}

}
