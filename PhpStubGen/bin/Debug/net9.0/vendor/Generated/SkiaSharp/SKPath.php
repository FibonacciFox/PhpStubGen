<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKPath
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A compound geometric path.
 */
class SKPath extends \SkiaSharp\SKObject implements \SkiaSharp\ISKSkipObjectRegistration
{
    /**
     * @var \SkiaSharp\SKPathFillType
     * Gets or sets the path's fill type.
     */
    public $FillType;

    /**
     * @var \SkiaSharp\SKPathConvexity
     * Gets or sets the path's convexity.
     */
    public $Convexity;

    /**
     * @var bool
     * Gets a value indicating whether the path is convex.
     */
    public $IsConvex;

    /**
     * @var bool
     * Gets a value indicating whether the path is concave.
     */
    public $IsConcave;

    /**
     * @var bool
     * Gets a value indicating whether or not the path is empty (contains no lines or curves).
     */
    public $IsEmpty;

    /**
     * @var bool
     * Gets a value indicating whether the path is a single oval or circle.
     */
    public $IsOval;

    /**
     * @var bool
     * Gets a value indicating whether the path is a single, round rectangle.
     */
    public $IsRoundRect;

    /**
     * @var bool
     * Gets a value indicating whether the path is a single, straight line.
     */
    public $IsLine;

    /**
     * @var bool
     * Gets a value indicating whether the path is a single rectangle.
     */
    public $IsRect;

    /**
     * @var \SkiaSharp\SKPathSegmentMask
     * Gets a set of flags indicating if the path contains one or more segments of that type.
     */
    public $SegmentMasks;

    /**
     * @var int
     * Gets the number of verbs in the path.
     */
    public $VerbCount;

    /**
     * @var int
     * Gets the number of points on the path.
     */
    public $PointCount;

    /**
     * @var array
     * Gets all the points in the path.
     */
    public $Points;

    /**
     * @var \SkiaSharp\SKPoint
     * Return the last point on the path. If no points have been added, (0, 0) is returned.
     */
    public $LastPoint;

    /**
     * @var \SkiaSharp\SKRect
     * Gets the bounds of the path's points. If the path contains zero points/verbs, this will return the empty rectangle.
     */
    public $Bounds;

    /**
     * @var \SkiaSharp\SKRect
     * Gets the "tight" bounds of the path. Unlike , the control points of curves are excluded.
     */
    public $TightBounds;

    /**
     * @method int GetPoints(array $points, int $max)
     * @method void Offset(float $dx, float $dy)
     * @method void MoveTo(float $x, float $y)
     * @method void RMoveTo(float $dx, float $dy)
     * @method void LineTo(float $x, float $y)
     * @method void RLineTo(float $dx, float $dy)
     * @method void QuadTo(float $x0, float $y0, float $x1, float $y1)
     * @method void RQuadTo(float $dx0, float $dy0, float $dx1, float $dy1)
     * @method void ConicTo(float $x0, float $y0, float $x1, float $y1, float $w)
     * @method void RConicTo(float $dx0, float $dy0, float $dx1, float $dy1, float $w)
     * @method void CubicTo(float $x0, float $y0, float $x1, float $y1, float $x2, float $y2)
     * @method void RCubicTo(float $dx0, float $dy0, float $dx1, float $dy1, float $dx2, float $dy2)
     * @method void ArcTo(\SkiaSharp\SKPoint $r, float $xAxisRotate, \SkiaSharp\SKPathArcSize $largeArc, \SkiaSharp\SKPathDirection $sweep, \SkiaSharp\SKPoint $xy)
     * @method void ArcTo(float $rx, float $ry, float $xAxisRotate, \SkiaSharp\SKPathArcSize $largeArc, \SkiaSharp\SKPathDirection $sweep, float $x, float $y)
     * @method void ArcTo(\SkiaSharp\SKRect $oval, float $startAngle, float $sweepAngle, bool $forceMoveTo)
     * @method void ArcTo(float $x1, float $y1, float $x2, float $y2, float $radius)
     * @method void RArcTo(float $rx, float $ry, float $xAxisRotate, \SkiaSharp\SKPathArcSize $largeArc, \SkiaSharp\SKPathDirection $sweep, float $x, float $y)
     * @method void AddRect(\SkiaSharp\SKRect $rect, \SkiaSharp\SKPathDirection $direction, int $startIndex)
     * @method void AddRoundRect(\SkiaSharp\SKRoundRect $rect, \SkiaSharp\SKPathDirection $direction, int $startIndex)
     * @method void AddRoundRect(\SkiaSharp\SKRect $rect, float $rx, float $ry, \SkiaSharp\SKPathDirection $dir)
     * @method void Transform(\SkiaSharp\SKMatrix $matrix, \SkiaSharp\SKPath $destination)
     * @method void AddPath(\SkiaSharp\SKPath $other, float $dx, float $dy, \SkiaSharp\SKPathAddMode $mode)
     * @method bool Op(\SkiaSharp\SKPath $other, \SkiaSharp\SKPathOp $op, \SkiaSharp\SKPath $result)
     * @method bool Simplify(\SkiaSharp\SKPath $result)
     * @method bool ToWinding(\SkiaSharp\SKPath $result)
     * @method int ConvertConicToQuads(\SkiaSharp\SKPoint $p0, \SkiaSharp\SKPoint $p1, \SkiaSharp\SKPoint $p2, float $w, array $pts, int $pow2)
     */
    /**
     * Returns the oval bounds of the path.
     * @return \SkiaSharp\SKRect Returns the oval bounds of the path.
     */
    public function GetOvalBounds() {}

    /**
     * Returns the round rectangle of the path.
     * @return \SkiaSharp\SKRoundRect Returns the round rectangle of the path.
     */
    public function GetRoundRect() {}

    /**
     * Returns the two points of the path.
     * @return array Returns the two points of the path.
     */
    public function GetLine() {}

    /**
     * Returns the rectangle of the path.
     * @return \SkiaSharp\SKRect Returns the rectangle of the path.
     */
    public function GetRect() {}

    /**
     * Returns the point at the specified index.
     * @param int $index The index of the point to return.
     * @return \SkiaSharp\SKPoint The point at the specified index.
     */
    public function GetPoint($index) {}

    /**
     * Returns a subset of points in the path. Up to max points are copied.
     * @param int $max The maximum number of points to copy into points.
     * @return array Returns the requested set of points.
     */
    public function GetPoints($max) {}

    /**
     * Returns true if the point (x, y) is contained by the path, taking into account the .
     * @param float $x The x-coordinate to check.
     * @param float $y The y-coordinate to check.
     * @return bool Returns true if the point (x, y) is contained by the path.
     */
    public function Contains($x, $y) {}

    /**
     * Set the beginning of the next contour to the point.
     * @param \SkiaSharp\SKPoint $offset The amount to offset the entire path.
     * @return void
     */
    public function Offset($offset) {}

    /**
     * Set the beginning of the next contour to the point.
     * @param \SkiaSharp\SKPoint $point The coordinates of the start of a new contour.
     * @return void
     */
    public function MoveTo($point) {}

    /**
     * Same as  but the coordinates are considered relative to the last point on this contour.
     * @param \SkiaSharp\SKPoint $point The amount to add to the coordinates of the last point on this contour, to specify the start of a new contour.
     * @return void
     */
    public function RMoveTo($point) {}

    /**
     * Add a line from the last point to the specified point (x, y).
     * @param \SkiaSharp\SKPoint $point The coordinates of the end of a line.
     * @return void
     */
    public function LineTo($point) {}

    /**
     * Same as  but the coordinates are considered relative to the last point on this contour.
     * @param \SkiaSharp\SKPoint $point The amount to add to the coordinates of the last point on this contour, to specify the end of a line.
     * @return void
     */
    public function RLineTo($point) {}

    /**
     * Add a quadratic bezier from the last point.
     * @param \SkiaSharp\SKPoint $point0 The coordinates of the control point on a quadratic curve.
     * @param \SkiaSharp\SKPoint $point1 The coordinates of the end point on a quadratic curve.
     * @return void
     */
    public function QuadTo($point0, $point1) {}

    /**
     * Same as  but the coordinates are considered relative to the last point on this contour.
     * @param \SkiaSharp\SKPoint $point0 The amount to add to the coordinates of the last point on this contour, to specify the control point on a quadratic curve.
     * @param \SkiaSharp\SKPoint $point1 The amount to add to the coordinates of the last point on this contour, to specify end point on a quadratic curve.
     * @return void
     */
    public function RQuadTo($point0, $point1) {}

    /**
     * Add a conic path from the last point.
     * @param \SkiaSharp\SKPoint $point0 The coordinates of the control point of the conic curve.
     * @param \SkiaSharp\SKPoint $point1 The coordinates of the end point of the conic curve.
     * @param float $w The weight of the conic curve.
     * @return void
     */
    public function ConicTo($point0, $point1, $w) {}

    /**
     * Same as  but the coordinates are considered relative to the last point on this contour.
     * @param \SkiaSharp\SKPoint $point0 The amount to add to the coordinates of the last point on this contour, to specify the control point of the conic curve.
     * @param \SkiaSharp\SKPoint $point1 The amount to add to the coordinates of the last point on this contour, to specify the end point of the conic curve.
     * @param float $w The weight of the conic curve.
     * @return void
     */
    public function RConicTo($point0, $point1, $w) {}

    /**
     * Adds a cubic bezier from the last point.
     * @param \SkiaSharp\SKPoint $point0 The coordinates of the 1st control point on a cubic curve.
     * @param \SkiaSharp\SKPoint $point1 The coordinates of the 2nd control point on a cubic curve.
     * @param \SkiaSharp\SKPoint $point2 The coordinates of the end point on a cubic curve.
     * @return void
     */
    public function CubicTo($point0, $point1, $point2) {}

    /**
     * Same as  but the coordinates are considered relative to the last point on this contour.
     * @param \SkiaSharp\SKPoint $point0 The amount to add to the coordinates of the last point on this contour, to specify the 1st control point on a cubic curve.
     * @param \SkiaSharp\SKPoint $point1 The amount to add to the coordinates of the last point on this contour, to specify the 2nd control point on a cubic curve.
     * @param \SkiaSharp\SKPoint $point2 The amount to add to the coordinates of the last point on this contour, to specify the end point on a cubic curve.
     * @return void
     */
    public function RCubicTo($point0, $point1, $point2) {}

    /**
     * Appends a line and arc to the current path.
     * @param \SkiaSharp\SKPoint $point1 The corner coordinates.
     * @param \SkiaSharp\SKPoint $point2 The destination coordinates.
     * @param float $radius The corner radius.
     * @return void
     */
    public function ArcTo($point1, $point2, $radius) {}

    /**
     * The same as , but the coordinates are considered relative to the last point on this contour.
     * @param \SkiaSharp\SKPoint $r The radius.
     * @param float $xAxisRotate The angle in degrees relative to the x-axis.
     * @param \SkiaSharp\SKPathArcSize $largeArc Determines whether the smallest or largest arc possible is drawn.
     * @param \SkiaSharp\SKPathDirection $sweep Determines if the arc should be swept in an anti-clockwise or clockwise direction.
     * @param \SkiaSharp\SKPoint $xy The destination coordinates relative to the last point.
     * @return void
     */
    public function RArcTo($r, $xAxisRotate, $largeArc, $sweep, $xy) {}

    /**
     * Closes the current contour.
     * @return void
     */
    public function Close() {}

    /**
     * Clear any lines and curves from the path, making it empty.
     * @return void
     */
    public function Rewind() {}

    /**
     * Clear any lines and curves from the path, making it empty.
     * @return void
     */
    public function Reset() {}

    /**
     * Adds a closed rectangle contour to the path.
     * @param \SkiaSharp\SKRect $rect The rectangle to add as a closed contour to the path
     * @param \SkiaSharp\SKPathDirection $direction The direction to wind the rectangle's contour.
     * @return void
     */
    public function AddRect($rect, $direction = null) {}

    /**
     * Adds a closed rectangle with rounded corners to the current path.
     * @param \SkiaSharp\SKRoundRect $rect The rounded rectangle.
     * @param \SkiaSharp\SKPathDirection $direction The direction to wind the rectangle's contour.
     * @return void
     */
    public function AddRoundRect($rect, $direction = null) {}

    /**
     * Adds a closed oval contour to the path.
     * @param \SkiaSharp\SKRect $rect The bounding oval to add as a closed contour to the path.
     * @param \SkiaSharp\SKPathDirection $direction The direction to wind the oval's contour.
     * @return void
     */
    public function AddOval($rect, $direction = null) {}

    /**
     * Adds the specified arc to the path as a new contour.
     * @param \SkiaSharp\SKRect $oval The bounds of oval used to define the size of the arc.
     * @param float $startAngle Starting angle (in degrees) where the arc begins.
     * @param float $sweepAngle Sweep angle (in degrees) measured clockwise.
     * @return void
     */
    public function AddArc($oval, $startAngle, $sweepAngle) {}

    /**
     * Computes a bounds that is conservatively "snug" around the path.
     * @return \SkiaSharp\SKRect Returns the bounds.
     */
    public function ComputeTightBounds() {}

    /**
     * Applies a transformation matrix to the all the elements in the path.
     * @param \SkiaSharp\SKMatrix $matrix The matrix to use for transformation.
     * @return void
     */
    public function Transform($matrix) {}

    /**
     * Extends the current path with the path elements from another path, using the specified extension mode.
     * @param \SkiaSharp\SKPath $other The path containing the elements to be added to the current path.
     * @param \SkiaSharp\SKPathAddMode $mode Determines how the  path contours are added to the path. On  mode, contours are added as new contours. On  mode, the last contour of the path is extended with the first contour of the  path.
     * @return void
     */
    public function AddPath($other, $mode = null) {}

    /**
     * Extends the current path with the path elements from another path in reverse order.
     * @param \SkiaSharp\SKPath $other The path containing the elements to be added to the current path.
     * @return void
     */
    public function AddPathReverse($other) {}

    /**
     * Adds a closed rectangle with rounded corners to the current path.
     * @param \SkiaSharp\SKRect $rect The bounds of a the rounded rectangle.
     * @param float $rx The x-radius of the rounded corners.
     * @param float $ry The y-radius of the rounded corners
     * @param \SkiaSharp\SKPathDirection $dir The direction to wind the rectangle's contour.
     * @return void
     */
    public function AddRoundedRect($rect, $rx, $ry, $dir = null) {}

    /**
     * Adds a closed circle contour to the path.
     * @param float $x The x-coordinate of the center of the circle.
     * @param float $y The y-coordinate of the center of the circle.
     * @param float $radius The radius of the circle.
     * @param \SkiaSharp\SKPathDirection $dir The direction to wind the circle's contour.
     * @return void
     */
    public function AddCircle($x, $y, $radius, $dir = null) {}

    /**
     * Adds a new contour made of just lines.
     * @param array $points The points that make up the polygon.
     * @param bool $close Whether or not to close the path.
     * @return void
     */
    public function AddPoly($points, $close = null) {}

    /**
     * Creates an iterator object to scan the all of the segments (lines, quadratics, cubics) of each contours in a path.
     * @param bool $forceClose When this is true, each contour (as defined by a new starting move command) will be completed with a close verb regardless of the contour's contents.
     * @return \SkiaSharp\SKPath\Iterator Returns an object that can be used to iterate over the various elements of the path.
     */
    public function CreateIterator($forceClose) {}

    /**
     * Creates a raw iterator object to scan the all of the segments (lines, quadratics, cubics) of each contours in a path.
     * @return \SkiaSharp\SKPath\RawIterator Returns an object that can be used to iterate over the various elements of the path.
     */
    public function CreateRawIterator() {}

    /**
     * Compute the result of a logical operation on two paths.
     * @param \SkiaSharp\SKPath $other The second operand.
     * @param \SkiaSharp\SKPathOp $op The logical operator.
     * @return \SkiaSharp\SKPath Returns the resulting path if the operation was successful, otherwise .
     */
    public function Op($other, $op) {}

    /**
     * Return a simplified copy of the current path.
     * @return \SkiaSharp\SKPath Returns the new path if simplification was successful, otherwise null.
     */
    public function Simplify() {}

    /**
     * To be added.
     * @return \SkiaSharp\SKPath To be added.
     */
    public function ToWinding() {}

    /**
     * Returns a SVG path data representation of the current path.
     * @return string
     */
    public function ToSvgPathData() {}

    /**
     * Creates a path based on the SVG path data string.
     * @param string $svgPath The SVG path data.
     * @return \SkiaSharp\SKPath Returns the new path if successful, otherwise .
     */
    public static function ParseSvgPathData($svgPath) {}

    /**
     * Chop a conic into a number of quads.
     * @param \SkiaSharp\SKPoint $p0 The coordinates of the starting point of the conic curve.
     * @param \SkiaSharp\SKPoint $p1 The coordinates of the control point of the conic curve.
     * @param \SkiaSharp\SKPoint $p2 The coordinates of the end point of the conic curve.
     * @param float $w The weight of the conic curve.
     * @param int $pow2 The tolerance to use (1 << pow2).
     * @return array Returns the collection of points that make up the conic curve.
     */
    public static function ConvertConicToQuads($p0, $p1, $p2, $w, $pow2) {}

}
