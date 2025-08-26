<?php
declare(strict_types=1);

namespace Avalonia\Rendering\Composition;

/**
 * Stub generated from .NET type Avalonia.Rendering.Composition.Compositor
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The Compositor class manages communication between UI-thread and render-thread parts of the composition engine. It also serves as a factory to create UI-thread parts of various composition objects
 */
class Compositor
{
    /**
     * @method \Avalonia\Rendering\Composition\Animations\ExpressionAnimation CreateExpressionAnimation(string $expression)
     */
    /**
     * Requests pending changes in the composition objects to be serialized and sent to the render thread
     * @return \System\Threading\Tasks\Task A task that completes when sent changes are applied on the render thread
     */
    public function RequestCommitAsync() {}

    /**
     * Requests pending changes in the composition objects to be serialized and sent to the render thread
     * @return \Avalonia\Rendering\Composition\Transport\CompositionBatch A CompositionBatch object that provides batch lifetime information
     */
    public function RequestCompositionBatchCommitAsync() {}

    /**
     * Enqueues a callback to be called before the next scheduled commit. If there is no scheduled commit it automatically schedules one This is useful for updating your composition tree objects after binding and layout passes have completed
     * @param \System\Action $action
     * @return void
     */
    public function RequestCompositionUpdate($action) {}

    /**
     * Attempts to get the Compositor instance that will be used by default for new TopLevels created by the current platform backend.  This won't work for every single platform backend and backend settings, e. g. with web we'll need to have separate Compositor instances per output HTML canvas since they don't share OpenGL state. Another case where default compositor won't be available is our planned multithreaded rendering mode where each window would get its own Compositor instance  This method is still useful for obtaining GPU device LUID to speed up initialization, but you should always check if default Compositor matches one used by our control once it gets attached to a TopLevel
     * @return \Avalonia\Rendering\Composition\Compositor
     */
    public static function TryGetDefaultCompositor() {}

    /**
     * @return \Avalonia\Rendering\Composition\CompositionContainerVisual
     */
    public function CreateContainerVisual() {}

    /**
     * @return \Avalonia\Rendering\Composition\Animations\ExpressionAnimation
     */
    public function CreateExpressionAnimation() {}

    /**
     * @return \Avalonia\Rendering\Composition\Animations\ImplicitAnimationCollection
     */
    public function CreateImplicitAnimationCollection() {}

    /**
     * @return \Avalonia\Rendering\Composition\Animations\CompositionAnimationGroup
     */
    public function CreateAnimationGroup() {}

    /**
     * @return \Avalonia\Rendering\Composition\CompositionSolidColorVisual
     */
    public function CreateSolidColorVisual() {}

    /**
     * @param \Avalonia\Rendering\Composition\CompositionCustomVisualHandler $handler
     * @return \Avalonia\Rendering\Composition\CompositionCustomVisual
     */
    public function CreateCustomVisual($handler) {}

    /**
     * @return \Avalonia\Rendering\Composition\CompositionSurfaceVisual
     */
    public function CreateSurfaceVisual() {}

    /**
     * @return \Avalonia\Rendering\Composition\CompositionDrawingSurface
     */
    public function CreateDrawingSurface() {}

    /**
     * @return \Avalonia\Rendering\Composition\ScalarKeyFrameAnimation
     */
    public function CreateScalarKeyFrameAnimation() {}

    /**
     * @return \Avalonia\Rendering\Composition\DoubleKeyFrameAnimation
     */
    public function CreateDoubleKeyFrameAnimation() {}

    /**
     * @return \Avalonia\Rendering\Composition\BooleanKeyFrameAnimation
     */
    public function CreateBooleanKeyFrameAnimation() {}

    /**
     * @return \Avalonia\Rendering\Composition\ColorKeyFrameAnimation
     */
    public function CreateColorKeyFrameAnimation() {}

    /**
     * @return \Avalonia\Rendering\Composition\VectorKeyFrameAnimation
     */
    public function CreateVectorKeyFrameAnimation() {}

    /**
     * @return \Avalonia\Rendering\Composition\Vector2KeyFrameAnimation
     */
    public function CreateVector2KeyFrameAnimation() {}

    /**
     * @return \Avalonia\Rendering\Composition\Vector3KeyFrameAnimation
     */
    public function CreateVector3KeyFrameAnimation() {}

    /**
     * @return \Avalonia\Rendering\Composition\Vector3DKeyFrameAnimation
     */
    public function CreateVector3DKeyFrameAnimation() {}

    /**
     * @return \Avalonia\Rendering\Composition\Vector4KeyFrameAnimation
     */
    public function CreateVector4KeyFrameAnimation() {}

    /**
     * @return \Avalonia\Rendering\Composition\QuaternionKeyFrameAnimation
     */
    public function CreateQuaternionKeyFrameAnimation() {}

}
