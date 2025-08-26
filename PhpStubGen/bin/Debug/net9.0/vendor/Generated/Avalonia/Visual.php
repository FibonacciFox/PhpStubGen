<?php
declare(strict_types=1);

namespace Avalonia;

/**
 * Stub generated from .NET type Avalonia.Visual
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Base class for controls that provides rendering and related visual properties.
 */
class Visual extends \Avalonia\StyledElement
{
    /**
     * @var \Avalonia\Rect
     * Gets the bounds of the control relative to its parent.
     */
    public $Bounds;

    /**
     * @var bool
     * Gets or sets a value indicating whether the control should be clipped to its bounds.
     */
    public $ClipToBounds;

    /**
     * @var \Avalonia\Media\Geometry
     * Gets or sets the geometry clip for this visual.
     */
    public $Clip;

    /**
     * @var bool
     * Gets a value indicating whether this control and all its parents are visible.
     */
    public $IsEffectivelyVisible;

    /**
     * @var bool
     * Gets or sets a value indicating whether this control is visible.
     */
    public $IsVisible;

    /**
     * @var float
     * Gets or sets the opacity of the control.
     */
    public $Opacity;

    /**
     * @var \Avalonia\Media\IBrush
     * Gets or sets the opacity mask of the control.
     */
    public $OpacityMask;

    /**
     * @var \Avalonia\Media\IEffect
     * Gets or sets the effect of the control.
     */
    public $Effect;

    /**
     * @var bool
     * Gets or sets a value indicating whether to apply mirror transform on this control.
     */
    public $HasMirrorTransform;

    /**
     * @var \Avalonia\Media\ITransform
     * Gets or sets the render transform of the control.
     */
    public $RenderTransform;

    /**
     * @var \Avalonia\RelativePoint
     * Gets or sets the transform origin of the control.
     */
    public $RenderTransformOrigin;

    /**
     * @var \Avalonia\Media\FlowDirection
     * Gets or sets the text flow direction.
     */
    public $FlowDirection;

    /**
     * @var int
     * Gets or sets the Z index of the control.
     */
    public $ZIndex;

    /**
     * @var \Pchp\Core\ClrEvent
     * Raised when the control is attached to a rooted visual tree.
     * Use: $hook = $this->AttachedToVisualTree->add(callable $callback);
     */
    public $AttachedToVisualTree;

    /**
     * @var \Pchp\Core\ClrEvent
     * Raised when the control is detached from a rooted visual tree.
     * Use: $hook = $this->DetachedFromVisualTree->add(callable $callback);
     */
    public $DetachedFromVisualTree;

    /**
     * Gets the value of the attached  on a control.
     * @param \Avalonia\Visual $visual The control.
     * @return \Avalonia\Media\FlowDirection The flow direction.
     */
    public static function GetFlowDirection($visual) {}

    /**
     * Sets the value of the attached  on a control.
     * @param \Avalonia\Visual $visual The control.
     * @param \Avalonia\Media\FlowDirection $value The property value to set.
     * @return void
     */
    public static function SetFlowDirection($visual, $value) {}

    /**
     * Invalidates the visual and queues a repaint.
     * @return void
     */
    public function InvalidateVisual() {}

    /**
     * Renders the visual to a .
     * @param \Avalonia\Media\DrawingContext $context The drawing context.
     * @return void
     */
    public function Render($context) {}

}
