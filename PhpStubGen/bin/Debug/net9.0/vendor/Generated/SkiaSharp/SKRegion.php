<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKRegion
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Encapsulates the geometric region used to specify clipping areas for drawing.
 */
class SKRegion extends \SkiaSharp\SKObject implements \SkiaSharp\ISKSkipObjectRegistration
{
    /**
     * @var bool
     * To be added.
     */
    public $IsEmpty;

    /**
     * @var bool
     * To be added.
     */
    public $IsRect;

    /**
     * @var bool
     * To be added.
     */
    public $IsComplex;

    /**
     * @var \SkiaSharp\SKRectI
     * Gets the bounds of this region.
     */
    public $Bounds;

    /**
     * @method bool Contains(\SkiaSharp\SKRegion $src)
     * @method bool Contains(\SkiaSharp\SKPointI $xy)
     * @method bool Contains(int $x, int $y)
     * @method bool Contains(\SkiaSharp\SKRectI $rect)
     * @method bool QuickReject(\SkiaSharp\SKRegion $region)
     * @method bool QuickReject(\SkiaSharp\SKPath $path)
     * @method bool Intersects(\SkiaSharp\SKRegion $region)
     * @method bool Intersects(\SkiaSharp\SKRectI $rect)
     * @method bool SetPath(\SkiaSharp\SKPath $path, \SkiaSharp\SKRegion $clip)
     * @method bool Op(int $left, int $top, int $right, int $bottom, \SkiaSharp\SKRegionOperation $op)
     * @method bool Op(\SkiaSharp\SKRegion $region, \SkiaSharp\SKRegionOperation $op)
     * @method bool Op(\SkiaSharp\SKPath $path, \SkiaSharp\SKRegionOperation $op)
     */
    /**
     * To be added.
     * @return \SkiaSharp\SKPath To be added.
     */
    public function GetBoundaryPath() {}

    /**
     * Check to see if the specified path is completely inside the current region.
     * @param \SkiaSharp\SKPath $path The path to check with.
     * @return bool Returns true if the specified path is completely inside the current region, otherwise false.
     */
    public function Contains($path) {}

    /**
     * To be added.
     * @param \SkiaSharp\SKRectI $rect To be added.
     * @return bool To be added.
     */
    public function QuickContains($rect) {}

    /**
     * To be added.
     * @param \SkiaSharp\SKRectI $rect To be added.
     * @return bool To be added.
     */
    public function QuickReject($rect) {}

    /**
     * Check to see if the specified path intersects with the current region.
     * @param \SkiaSharp\SKPath $path The path to check with.
     * @return bool Returns true if the specified path has a non-empty intersection with the current region.
     */
    public function Intersects($path) {}

    /**
     * To be added.
     * @return void
     */
    public function SetEmpty() {}

    /**
     * Set this region to the specified region.
     * @param \SkiaSharp\SKRegion $region The replacement region.
     * @return bool Return true if the resulting region is non-empty.
     */
    public function SetRegion($region) {}

    /**
     * Set this region to the specified rectangle.
     * @param \SkiaSharp\SKRectI $rect The replacement rectangle.
     * @return bool Returns true if the resulting region is non-empty.
     */
    public function SetRect($rect) {}

    /**
     * To be added.
     * @param array $rects To be added.
     * @return bool To be added.
     */
    public function SetRects($rects) {}

    /**
     * Set this region to the area described by the path, clipped to the current region.
     * @param \SkiaSharp\SKPath $path The replacement path.
     * @return bool Returns true if the resulting region is non-empty.
     */
    public function SetPath($path) {}

    /**
     * To be added.
     * @param int $x To be added.
     * @param int $y To be added.
     * @return void
     */
    public function Translate($x, $y) {}

    /**
     * Set this region to the result of applying the operation to this region and the specified rectangle.
     * @param \SkiaSharp\SKRectI $rect The rectangle to apply the operator on.
     * @param \SkiaSharp\SKRegionOperation $op The operator to apply.
     * @return bool Returns true if the resulting region is non-empty.
     */
    public function Op($rect, $op) {}

    /**
     * To be added.
     * @return \SkiaSharp\SKRegion\RectIterator To be added.
     */
    public function CreateRectIterator() {}

    /**
     * To be added.
     * @param \SkiaSharp\SKRectI $clip To be added.
     * @return \SkiaSharp\SKRegion\ClipIterator To be added.
     */
    public function CreateClipIterator($clip) {}

    /**
     * To be added.
     * @param int $y To be added.
     * @param int $left To be added.
     * @param int $right To be added.
     * @return \SkiaSharp\SKRegion\SpanIterator To be added.
     */
    public function CreateSpanIterator($y, $left, $right) {}

}
