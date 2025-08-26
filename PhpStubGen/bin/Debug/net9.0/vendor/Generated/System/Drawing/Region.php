<?php
declare(strict_types=1);

namespace System\Drawing;

/**
 * Stub generated from .NET type System.Drawing.Region
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class Region extends \System\MarshalByRefObject implements \System\IDisposable
{
    /**
     * @method void Complement(\System\Drawing\Rectangle $rect)
     * @method void Complement(\System\Drawing\RectangleF $rect)
     * @method void Complement(\System\Drawing\Region $region)
     * @method void Exclude(\System\Drawing\Rectangle $rect)
     * @method void Exclude(\System\Drawing\RectangleF $rect)
     * @method void Exclude(\System\Drawing\Region $region)
     * @method void Intersect(\System\Drawing\Rectangle $rect)
     * @method void Intersect(\System\Drawing\RectangleF $rect)
     * @method void Intersect(\System\Drawing\Region $region)
     * @method bool IsVisible(\System\Drawing\Point $point, \System\Drawing\Graphics $g)
     * @method bool IsVisible(\System\Drawing\PointF $point)
     * @method bool IsVisible(\System\Drawing\PointF $point, \System\Drawing\Graphics $g)
     * @method bool IsVisible(\System\Drawing\Rectangle $rect)
     * @method bool IsVisible(\System\Drawing\Rectangle $rect, \System\Drawing\Graphics $g)
     * @method bool IsVisible(\System\Drawing\RectangleF $rect)
     * @method bool IsVisible(\System\Drawing\RectangleF $rect, \System\Drawing\Graphics $g)
     * @method bool IsVisible(int $x, int $y, \System\Drawing\Graphics $g)
     * @method bool IsVisible(int $x, int $y, int $width, int $height)
     * @method bool IsVisible(int $x, int $y, int $width, int $height, \System\Drawing\Graphics $g)
     * @method bool IsVisible(float $x, float $y)
     * @method bool IsVisible(float $x, float $y, \System\Drawing\Graphics $g)
     * @method bool IsVisible(float $x, float $y, float $width, float $height)
     * @method bool IsVisible(float $x, float $y, float $width, float $height, \System\Drawing\Graphics $g)
     * @method void Translate(float $dx, float $dy)
     * @method void Union(\System\Drawing\Rectangle $rect)
     * @method void Union(\System\Drawing\RectangleF $rect)
     * @method void Union(\System\Drawing\Region $region)
     * @method void Xor(\System\Drawing\Rectangle $rect)
     * @method void Xor(\System\Drawing\RectangleF $rect)
     * @method void Xor(\System\Drawing\Region $region)
     */
    /**
     * @return \System\Drawing\Region
     */
    public function Clone() {}

    /**
     * @param \System\Drawing\Drawing2D\GraphicsPath $path
     * @return void
     */
    public function Complement($path) {}

    /**
     * @return void
     */
    public function Dispose() {}

    /**
     * @param \System\Drawing\Region $region
     * @param \System\Drawing\Graphics $g
     * @return bool
     */
    public function Equals($region, $g) {}

    /**
     * @param \System\Drawing\Drawing2D\GraphicsPath $path
     * @return void
     */
    public function Exclude($path) {}

    /**
     * @param \System\IntPtr $hrgn
     * @return \System\Drawing\Region
     */
    public static function FromHrgn($hrgn) {}

    /**
     * @param \System\Drawing\Graphics $g
     * @return \System\Drawing\RectangleF
     */
    public function GetBounds($g) {}

    /**
     * @param \System\Drawing\Graphics $g
     * @return \System\IntPtr
     */
    public function GetHrgn($g) {}

    /**
     * @return \System\Drawing\Drawing2D\RegionData
     */
    public function GetRegionData() {}

    /**
     * @param \System\Drawing\Drawing2D\Matrix $matrix
     * @return array
     */
    public function GetRegionScans($matrix) {}

    /**
     * @param \System\Drawing\Drawing2D\GraphicsPath $path
     * @return void
     */
    public function Intersect($path) {}

    /**
     * @param \System\Drawing\Graphics $g
     * @return bool
     */
    public function IsEmpty($g) {}

    /**
     * @param \System\Drawing\Graphics $g
     * @return bool
     */
    public function IsInfinite($g) {}

    /**
     * @param \System\Drawing\Point $point
     * @return bool
     */
    public function IsVisible($point) {}

    /**
     * @return void
     */
    public function MakeEmpty() {}

    /**
     * @return void
     */
    public function MakeInfinite() {}

    /**
     * @param \System\IntPtr $regionHandle
     * @return void
     */
    public function ReleaseHrgn($regionHandle) {}

    /**
     * @param \System\Drawing\Drawing2D\Matrix $matrix
     * @return void
     */
    public function Transform($matrix) {}

    /**
     * @param int $dx
     * @param int $dy
     * @return void
     */
    public function Translate($dx, $dy) {}

    /**
     * @param \System\Drawing\Drawing2D\GraphicsPath $path
     * @return void
     */
    public function Union($path) {}

    /**
     * @param \System\Drawing\Drawing2D\GraphicsPath $path
     * @return void
     */
    public function Xor($path) {}

}
