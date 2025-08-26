<?php
declare(strict_types=1);

namespace Avalonia\Media;

/**
 * Stub generated from .NET type Avalonia.Media.PreciseEllipticArcHelper.EllipticalArc
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * This class represents an elliptical arc on a 2D plane.  This class is adapted for use with WPF StreamGeometryContext, and needs to be created explicitly for each particular arc.  Some helpers  It can handle ellipses which are not aligned with the x and y reference axes of the plane, as well as their parts.  Another improvement is that this class can handle degenerated cases like for example very flat ellipses(semi-minor axis much smaller than semi-major axis) and drawing of very small parts of such ellipses at very high magnification scales.This imply monitoring the drawing approximation error for extremely small values.Such cases occur for example while drawing orbits of comets near the perihelion.  When the arc does not cover the complete ellipse, the lines joining the center of the ellipse to the endpoints can optionally be included or not in the outline, hence allowing to use it for pie-charts rendering. If these lines are not included, the curve is not naturally closed.
 */
class EllipticalArc
{
    /**
     * @var bool
     */
    public $DrawInOppositeDirection;

    /**
     * @method bool Contains(float $x, float $y)
     * @method bool Contains(float $x, float $y, float $w, float $h)
     * @method bool Contains(\Avalonia\Rect $r)
     * @method void BuildArc(\Avalonia\Media\StreamGeometryContext $path, int $degree, float $threshold, bool $openNewFigure)
     * @method void BuildArc(\Avalonia\Media\StreamGeometryContext $path, \Avalonia\Point $p1, \Avalonia\Point $p2, \Avalonia\Size $size, float $theta, bool $isLargeArc, bool $clockwise)
     * @method bool Intersects(float $x, float $y, float $w, float $h)
     */
    /**
     * Sets the maximal degree allowed for Bezier curve approximation.
     * @param int $maxDegree Maximal allowed degree (must be between 1 and 3)
     * @return void
     */
    public function SetMaxDegree($maxDegree) {}

    /**
     * Sets the default flatness for Bezier curve approximation
     * @param float $defaultFlatness default flatness (must be greater than 1e-10)
     * @return void
     */
    public function SetDefaultFlatness($defaultFlatness) {}

    /**
     * Estimate the approximation error for a sub-arc of the instance
     * @param int $degree Degree of the Bezier curve to use (1, 2 or 3)
     * @param float $etaA Start angle of the sub-arc
     * @param float $etaB End angle of the sub-arc
     * @return float Upper bound of the approximation error between the Bezier curve and the real ellipse
     */
    public function EstimateError($degree, $etaA, $etaB) {}

    /**
     * Get the elliptical arc point for a given angular parameter
     * @param float $lambda Angular parameter for which point is desired
     * @return \Avalonia\Point The desired elliptical arc point location
     */
    public function PointAt($lambda) {}

    /**
     * Tests if a specified Point2D is inside the boundary of a closed path derived from this arc. The closed path is derived with respect to the IsPieSlice value.
     * @param \Avalonia\Point $p Test point
     * @return bool true if the specified point is inside a closed path derived from this arc
     */
    public function Contains($p) {}

    /**
     * Returns an integer Rectangle that completely encloses the closed path derived from this arc. The closed path is derived with respect to the IsPieSlice value.
     * @return \Avalonia\Rect
     */
    public function GetBounds() {}

    /**
     * Builds the arc outline using given StreamGeometryContext and default (max) Bezier curve degree and acceptable error of half a pixel (0.5)
     * @param \Avalonia\Media\StreamGeometryContext $path A StreamGeometryContext to output the path commands to
     * @return void
     */
    public function BuildArc($path) {}

    /**
     * Tests if the interior of the closed path derived from this arc intersects the interior of a specified rectangular area. The closed path is derived with respect to the IsPieSlice value.
     * @param \Avalonia\Rect $r
     * @return bool
     */
    public function Intersects($r) {}

}
