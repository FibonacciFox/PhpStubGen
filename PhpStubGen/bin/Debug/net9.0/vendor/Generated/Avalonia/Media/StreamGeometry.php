<?php
declare(strict_types=1);

namespace Avalonia\Media;

/**
 * Stub generated from .NET type Avalonia.Media.StreamGeometry
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the geometry of an arbitrarily complex shape.
 */
class StreamGeometry extends \Avalonia\Media\Geometry
{
    /**
     * Creates a  from a string.
     * @param string $s The string.
     * @return \Avalonia\Media\StreamGeometry A .
     */
    public static function Parse($s) {}

    /**
     * @return \Avalonia\Media\Geometry
     */
    public function Clone() {}

    /**
     * Opens the geometry to start defining it.
     * @return \Avalonia\Media\StreamGeometryContext A  which can be used to define the geometry.
     */
    public function Open() {}

}
