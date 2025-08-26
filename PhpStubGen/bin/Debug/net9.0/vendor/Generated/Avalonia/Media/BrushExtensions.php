<?php
declare(strict_types=1);

namespace Avalonia\Media;

/**
 * Stub generated from .NET type Avalonia.Media.BrushExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Extension methods for brush classes.
 */
abstract class BrushExtensions
{
    /**
     * @method \Avalonia\Media\Immutable\ImmutableDashStyle ToImmutable(\Avalonia\Media\IDashStyle $style)
     * @method \Avalonia\Media\Immutable\ImmutablePen ToImmutable(\Avalonia\Media\IPen $pen)
     */
    /**
     * Converts a brush to an immutable brush.
     * @param \Avalonia\Media\IBrush $brush The brush.
     * @return \Avalonia\Media\IImmutableBrush The result of calling  if the brush is mutable, otherwise .
     */
    public static function ToImmutable($brush) {}

}
