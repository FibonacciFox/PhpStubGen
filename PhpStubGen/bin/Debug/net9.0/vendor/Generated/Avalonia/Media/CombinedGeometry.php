<?php
declare(strict_types=1);

namespace Avalonia\Media;

/**
 * Stub generated from .NET type Avalonia.Media.CombinedGeometry
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a 2-D geometric shape defined by the combination of two Geometry objects.
 */
class CombinedGeometry extends \Avalonia\Media\Geometry
{
    /**
     * @var \Avalonia\Media\Geometry
     * Gets or sets the first  object of this object.
     */
    public $Geometry1;

    /**
     * @var \Avalonia\Media\Geometry
     * Gets or sets the second  object of this object.
     */
    public $Geometry2;

    /**
     * @var \Avalonia\Media\GeometryCombineMode
     * Gets or sets the method by which the two geometries (specified by the and  properties) are combined. The default value is .
     */
    public $GeometryCombineMode;

    /**
     * @return \Avalonia\Media\Geometry
     */
    public function Clone() {}

}
