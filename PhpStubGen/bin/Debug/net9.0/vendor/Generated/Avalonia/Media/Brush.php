<?php
declare(strict_types=1);

namespace Avalonia\Media;

/**
 * Stub generated from .NET type Avalonia.Media.Brush
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Describes how an area is painted.
 */
abstract class Brush extends \Avalonia\Animation\Animatable implements \Avalonia\Media\IBrush, \Avalonia\Rendering\Composition\ICompositorSerializable
{
    /**
     * @var float
     * Gets or sets the opacity of the brush.
     */
    public $Opacity;

    /**
     * @var \Avalonia\Media\ITransform
     * Gets or sets the transform of the brush.
     */
    public $Transform;

    /**
     * @var \Avalonia\RelativePoint
     * Gets or sets the origin of the brush
     */
    public $TransformOrigin;

    /**
     * Parses a brush string.
     * @param string $s The brush string.
     * @return \Avalonia\Media\IBrush The .
     */
    public static function Parse($s) {}

    /**
     * @return float
     */
    public function get_Opacity() {}

    /**
     * @return \Avalonia\Media\ITransform
     */
    public function get_Transform() {}

    /**
     * @return \Avalonia\RelativePoint
     */
    public function get_TransformOrigin() {}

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
