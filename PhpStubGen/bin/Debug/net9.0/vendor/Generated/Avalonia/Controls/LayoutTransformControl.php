<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.LayoutTransformControl
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Control that implements support for transformations as if applied by LayoutTransform.
 */
class LayoutTransformControl extends \Avalonia\Controls\Decorator
{
    /**
     * @var \Avalonia\Media\ITransform
     * Gets or sets a graphics transformation that should apply to this element when layout is performed.
     */
    public $LayoutTransform;

    /**
     * @var bool
     * Utilize the  for layout transforms.
     */
    public $UseRenderTransform;

    /**
     * @var \Avalonia\Controls\Control
     */
    public $TransformRoot;

}
