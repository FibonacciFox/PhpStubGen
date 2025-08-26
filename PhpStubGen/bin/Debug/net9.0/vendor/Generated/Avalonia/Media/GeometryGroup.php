<?php
declare(strict_types=1);

namespace Avalonia\Media;

/**
 * Stub generated from .NET type Avalonia.Media.GeometryGroup
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a composite geometry, composed of other  objects.
 */
class GeometryGroup extends \Avalonia\Media\Geometry
{
    /**
     * @var \Avalonia\Media\GeometryCollection
     * Gets or sets the collection that contains the child geometries.
     */
    public $Children;

    /**
     * @var \Avalonia\Media\FillRule
     * Gets or sets how the intersecting areas of the objects contained in this are combined. The default is .
     */
    public $FillRule;

    /**
     * @return \Avalonia\Media\Geometry
     */
    public function Clone() {}

}
