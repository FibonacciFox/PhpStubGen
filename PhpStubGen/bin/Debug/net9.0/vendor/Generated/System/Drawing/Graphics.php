<?php
declare(strict_types=1);

namespace System\Drawing;

/**
 * Stub generated from .NET type System.Drawing.Graphics
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class Graphics extends \System\MarshalByRefObject implements \System\Drawing\IDeviceContext
{
    /**
     * @var \System\Drawing\Region
     */
    public $Clip;

    /**
     * @var \System\Drawing\RectangleF
     */
    public $ClipBounds;

    /**
     * @var \System\Drawing\Drawing2D\CompositingMode
     */
    public $CompositingMode;

    /**
     * @var \System\Drawing\Drawing2D\CompositingQuality
     */
    public $CompositingQuality;

    /**
     * @var float
     */
    public $DpiX;

    /**
     * @var float
     */
    public $DpiY;

    /**
     * @var \System\Drawing\Drawing2D\InterpolationMode
     */
    public $InterpolationMode;

    /**
     * @var bool
     */
    public $IsClipEmpty;

    /**
     * @var bool
     */
    public $IsVisibleClipEmpty;

    /**
     * @var float
     */
    public $PageScale;

    /**
     * @var \System\Drawing\GraphicsUnit
     */
    public $PageUnit;

    /**
     * @var \System\Drawing\Drawing2D\PixelOffsetMode
     */
    public $PixelOffsetMode;

    /**
     * @var \System\Drawing\Point
     */
    public $RenderingOrigin;

    /**
     * @var \System\Drawing\Drawing2D\SmoothingMode
     */
    public $SmoothingMode;

    /**
     * @var int
     */
    public $TextContrast;

    /**
     * @var \System\Drawing\Text\TextRenderingHint
     */
    public $TextRenderingHint;

    /**
     * @var \System\Drawing\Drawing2D\Matrix
     */
    public $Transform;

    /**
     * @var \System\Drawing\RectangleF
     */
    public $VisibleClipBounds;

    /**
     * @method \System\Drawing\Drawing2D\GraphicsContainer BeginContainer(\System\Drawing\Rectangle $dstrect, \System\Drawing\Rectangle $srcrect, \System\Drawing\GraphicsUnit $unit)
     * @method \System\Drawing\Drawing2D\GraphicsContainer BeginContainer(\System\Drawing\RectangleF $dstrect, \System\Drawing\RectangleF $srcrect, \System\Drawing\GraphicsUnit $unit)
     * @method void CopyFromScreen(\System\Drawing\Point $upperLeftSource, \System\Drawing\Point $upperLeftDestination, \System\Drawing\Size $blockRegionSize, \System\Drawing\CopyPixelOperation $copyPixelOperation)
     * @method void CopyFromScreen(int $sourceX, int $sourceY, int $destinationX, int $destinationY, \System\Drawing\Size $blockRegionSize)
     * @method void CopyFromScreen(int $sourceX, int $sourceY, int $destinationX, int $destinationY, \System\Drawing\Size $blockRegionSize, \System\Drawing\CopyPixelOperation $copyPixelOperation)
     * @method void DrawArc(\System\Drawing\Pen $pen, \System\Drawing\RectangleF $rect, float $startAngle, float $sweepAngle)
     * @method void DrawArc(\System\Drawing\Pen $pen, int $x, int $y, int $width, int $height, int $startAngle, int $sweepAngle)
     * @method void DrawArc(\System\Drawing\Pen $pen, float $x, float $y, float $width, float $height, float $startAngle, float $sweepAngle)
     * @method void DrawBezier(\System\Drawing\Pen $pen, \System\Drawing\PointF $pt1, \System\Drawing\PointF $pt2, \System\Drawing\PointF $pt3, \System\Drawing\PointF $pt4)
     * @method void DrawBezier(\System\Drawing\Pen $pen, float $x1, float $y1, float $x2, float $y2, float $x3, float $y3, float $x4, float $y4)
     * @method void DrawBeziers(\System\Drawing\Pen $pen, array $points)
     * @method void DrawClosedCurve(\System\Drawing\Pen $pen, array $points, float $tension, \System\Drawing\Drawing2D\FillMode $fillmode)
     * @method void DrawClosedCurve(\System\Drawing\Pen $pen, array $points)
     * @method void DrawClosedCurve(\System\Drawing\Pen $pen, array $points, float $tension, \System\Drawing\Drawing2D\FillMode $fillmode)
     * @method void DrawCurve(\System\Drawing\Pen $pen, array $points, int $offset, int $numberOfSegments)
     * @method void DrawCurve(\System\Drawing\Pen $pen, array $points, int $offset, int $numberOfSegments, float $tension)
     * @method void DrawCurve(\System\Drawing\Pen $pen, array $points, float $tension)
     * @method void DrawCurve(\System\Drawing\Pen $pen, array $points)
     * @method void DrawCurve(\System\Drawing\Pen $pen, array $points, int $offset, int $numberOfSegments, float $tension)
     * @method void DrawCurve(\System\Drawing\Pen $pen, array $points, float $tension)
     * @method void DrawEllipse(\System\Drawing\Pen $pen, \System\Drawing\RectangleF $rect)
     * @method void DrawEllipse(\System\Drawing\Pen $pen, int $x, int $y, int $width, int $height)
     * @method void DrawEllipse(\System\Drawing\Pen $pen, float $x, float $y, float $width, float $height)
     * @method void DrawIcon(\System\Drawing\Icon $icon, int $x, int $y)
     * @method void DrawImage(\System\Drawing\Image $image, \System\Drawing\PointF $point)
     * @method void DrawImage(\System\Drawing\Image $image, array $destPoints)
     * @method void DrawImage(\System\Drawing\Image $image, array $destPoints, \System\Drawing\RectangleF $srcRect, \System\Drawing\GraphicsUnit $srcUnit)
     * @method void DrawImage(\System\Drawing\Image $image, array $destPoints, \System\Drawing\RectangleF $srcRect, \System\Drawing\GraphicsUnit $srcUnit, \System\Drawing\Imaging\ImageAttributes $imageAttr)
     * @method void DrawImage(\System\Drawing\Image $image, array $destPoints, \System\Drawing\RectangleF $srcRect, \System\Drawing\GraphicsUnit $srcUnit, \System\Drawing\Imaging\ImageAttributes $imageAttr, \System\Drawing\Graphics\DrawImageAbort $callback)
     * @method void DrawImage(\System\Drawing\Image $image, array $destPoints, \System\Drawing\RectangleF $srcRect, \System\Drawing\GraphicsUnit $srcUnit, \System\Drawing\Imaging\ImageAttributes $imageAttr, \System\Drawing\Graphics\DrawImageAbort $callback, int $callbackData)
     * @method void DrawImage(\System\Drawing\Image $image, array $destPoints)
     * @method void DrawImage(\System\Drawing\Image $image, array $destPoints, \System\Drawing\Rectangle $srcRect, \System\Drawing\GraphicsUnit $srcUnit)
     * @method void DrawImage(\System\Drawing\Image $image, array $destPoints, \System\Drawing\Rectangle $srcRect, \System\Drawing\GraphicsUnit $srcUnit, \System\Drawing\Imaging\ImageAttributes $imageAttr)
     * @method void DrawImage(\System\Drawing\Image $image, array $destPoints, \System\Drawing\Rectangle $srcRect, \System\Drawing\GraphicsUnit $srcUnit, \System\Drawing\Imaging\ImageAttributes $imageAttr, \System\Drawing\Graphics\DrawImageAbort $callback)
     * @method void DrawImage(\System\Drawing\Image $image, array $destPoints, \System\Drawing\Rectangle $srcRect, \System\Drawing\GraphicsUnit $srcUnit, \System\Drawing\Imaging\ImageAttributes $imageAttr, \System\Drawing\Graphics\DrawImageAbort $callback, int $callbackData)
     * @method void DrawImage(\System\Drawing\Image $image, \System\Drawing\Rectangle $rect)
     * @method void DrawImage(\System\Drawing\Image $image, \System\Drawing\Rectangle $destRect, \System\Drawing\Rectangle $srcRect, \System\Drawing\GraphicsUnit $srcUnit)
     * @method void DrawImage(\System\Drawing\Image $image, \System\Drawing\Rectangle $destRect, int $srcX, int $srcY, int $srcWidth, int $srcHeight, \System\Drawing\GraphicsUnit $srcUnit)
     * @method void DrawImage(\System\Drawing\Image $image, \System\Drawing\Rectangle $destRect, int $srcX, int $srcY, int $srcWidth, int $srcHeight, \System\Drawing\GraphicsUnit $srcUnit, \System\Drawing\Imaging\ImageAttributes $imageAttr)
     * @method void DrawImage(\System\Drawing\Image $image, \System\Drawing\Rectangle $destRect, int $srcX, int $srcY, int $srcWidth, int $srcHeight, \System\Drawing\GraphicsUnit $srcUnit, \System\Drawing\Imaging\ImageAttributes $imageAttr, \System\Drawing\Graphics\DrawImageAbort $callback)
     * @method void DrawImage(\System\Drawing\Image $image, \System\Drawing\Rectangle $destRect, int $srcX, int $srcY, int $srcWidth, int $srcHeight, \System\Drawing\GraphicsUnit $srcUnit, \System\Drawing\Imaging\ImageAttributes $imageAttrs, \System\Drawing\Graphics\DrawImageAbort $callback, \System\IntPtr $callbackData)
     * @method void DrawImage(\System\Drawing\Image $image, \System\Drawing\Rectangle $destRect, float $srcX, float $srcY, float $srcWidth, float $srcHeight, \System\Drawing\GraphicsUnit $srcUnit)
     * @method void DrawImage(\System\Drawing\Image $image, \System\Drawing\Rectangle $destRect, float $srcX, float $srcY, float $srcWidth, float $srcHeight, \System\Drawing\GraphicsUnit $srcUnit, \System\Drawing\Imaging\ImageAttributes $imageAttrs)
     * @method void DrawImage(\System\Drawing\Image $image, \System\Drawing\Rectangle $destRect, float $srcX, float $srcY, float $srcWidth, float $srcHeight, \System\Drawing\GraphicsUnit $srcUnit, \System\Drawing\Imaging\ImageAttributes $imageAttrs, \System\Drawing\Graphics\DrawImageAbort $callback)
     * @method void DrawImage(\System\Drawing\Image $image, \System\Drawing\Rectangle $destRect, float $srcX, float $srcY, float $srcWidth, float $srcHeight, \System\Drawing\GraphicsUnit $srcUnit, \System\Drawing\Imaging\ImageAttributes $imageAttrs, \System\Drawing\Graphics\DrawImageAbort $callback, \System\IntPtr $callbackData)
     * @method void DrawImage(\System\Drawing\Image $image, \System\Drawing\RectangleF $rect)
     * @method void DrawImage(\System\Drawing\Image $image, \System\Drawing\RectangleF $destRect, \System\Drawing\RectangleF $srcRect, \System\Drawing\GraphicsUnit $srcUnit)
     * @method void DrawImage(\System\Drawing\Image $image, int $x, int $y)
     * @method void DrawImage(\System\Drawing\Image $image, int $x, int $y, \System\Drawing\Rectangle $srcRect, \System\Drawing\GraphicsUnit $srcUnit)
     * @method void DrawImage(\System\Drawing\Image $image, int $x, int $y, int $width, int $height)
     * @method void DrawImage(\System\Drawing\Image $image, float $x, float $y)
     * @method void DrawImage(\System\Drawing\Image $image, float $x, float $y, \System\Drawing\RectangleF $srcRect, \System\Drawing\GraphicsUnit $srcUnit)
     * @method void DrawImage(\System\Drawing\Image $image, float $x, float $y, float $width, float $height)
     * @method void DrawImageUnscaled(\System\Drawing\Image $image, \System\Drawing\Rectangle $rect)
     * @method void DrawImageUnscaled(\System\Drawing\Image $image, int $x, int $y)
     * @method void DrawImageUnscaled(\System\Drawing\Image $image, int $x, int $y, int $width, int $height)
     * @method void DrawLine(\System\Drawing\Pen $pen, \System\Drawing\PointF $pt1, \System\Drawing\PointF $pt2)
     * @method void DrawLine(\System\Drawing\Pen $pen, int $x1, int $y1, int $x2, int $y2)
     * @method void DrawLine(\System\Drawing\Pen $pen, float $x1, float $y1, float $x2, float $y2)
     * @method void DrawLines(\System\Drawing\Pen $pen, array $points)
     * @method void DrawPie(\System\Drawing\Pen $pen, \System\Drawing\RectangleF $rect, float $startAngle, float $sweepAngle)
     * @method void DrawPie(\System\Drawing\Pen $pen, int $x, int $y, int $width, int $height, int $startAngle, int $sweepAngle)
     * @method void DrawPie(\System\Drawing\Pen $pen, float $x, float $y, float $width, float $height, float $startAngle, float $sweepAngle)
     * @method void DrawPolygon(\System\Drawing\Pen $pen, array $points)
     * @method void DrawRectangle(\System\Drawing\Pen $pen, int $x, int $y, int $width, int $height)
     * @method void DrawRectangle(\System\Drawing\Pen $pen, float $x, float $y, float $width, float $height)
     * @method void DrawRectangles(\System\Drawing\Pen $pen, array $rects)
     * @method void DrawString(string $s, \System\Drawing\Font $font, \System\Drawing\Brush $brush, \System\Drawing\PointF $point, \System\Drawing\StringFormat $format)
     * @method void DrawString(string $s, \System\Drawing\Font $font, \System\Drawing\Brush $brush, \System\Drawing\RectangleF $layoutRectangle)
     * @method void DrawString(string $s, \System\Drawing\Font $font, \System\Drawing\Brush $brush, \System\Drawing\RectangleF $layoutRectangle, \System\Drawing\StringFormat $format)
     * @method void DrawString(string $s, \System\Drawing\Font $font, \System\Drawing\Brush $brush, float $x, float $y)
     * @method void DrawString(string $s, \System\Drawing\Font $font, \System\Drawing\Brush $brush, float $x, float $y, \System\Drawing\StringFormat $format)
     * @method void EnumerateMetafile(\System\Drawing\Imaging\Metafile $metafile, \System\Drawing\Point $destPoint, \System\Drawing\Graphics\EnumerateMetafileProc $callback, \System\IntPtr $callbackData)
     * @method void EnumerateMetafile(\System\Drawing\Imaging\Metafile $metafile, \System\Drawing\Point $destPoint, \System\Drawing\Graphics\EnumerateMetafileProc $callback, \System\IntPtr $callbackData, \System\Drawing\Imaging\ImageAttributes $imageAttr)
     * @method void EnumerateMetafile(\System\Drawing\Imaging\Metafile $metafile, \System\Drawing\Point $destPoint, \System\Drawing\Rectangle $srcRect, \System\Drawing\GraphicsUnit $srcUnit, \System\Drawing\Graphics\EnumerateMetafileProc $callback)
     * @method void EnumerateMetafile(\System\Drawing\Imaging\Metafile $metafile, \System\Drawing\Point $destPoint, \System\Drawing\Rectangle $srcRect, \System\Drawing\GraphicsUnit $srcUnit, \System\Drawing\Graphics\EnumerateMetafileProc $callback, \System\IntPtr $callbackData)
     * @method void EnumerateMetafile(\System\Drawing\Imaging\Metafile $metafile, \System\Drawing\Point $destPoint, \System\Drawing\Rectangle $srcRect, \System\Drawing\GraphicsUnit $unit, \System\Drawing\Graphics\EnumerateMetafileProc $callback, \System\IntPtr $callbackData, \System\Drawing\Imaging\ImageAttributes $imageAttr)
     * @method void EnumerateMetafile(\System\Drawing\Imaging\Metafile $metafile, \System\Drawing\PointF $destPoint, \System\Drawing\Graphics\EnumerateMetafileProc $callback)
     * @method void EnumerateMetafile(\System\Drawing\Imaging\Metafile $metafile, \System\Drawing\PointF $destPoint, \System\Drawing\Graphics\EnumerateMetafileProc $callback, \System\IntPtr $callbackData)
     * @method void EnumerateMetafile(\System\Drawing\Imaging\Metafile $metafile, \System\Drawing\PointF $destPoint, \System\Drawing\Graphics\EnumerateMetafileProc $callback, \System\IntPtr $callbackData, \System\Drawing\Imaging\ImageAttributes $imageAttr)
     * @method void EnumerateMetafile(\System\Drawing\Imaging\Metafile $metafile, \System\Drawing\PointF $destPoint, \System\Drawing\RectangleF $srcRect, \System\Drawing\GraphicsUnit $srcUnit, \System\Drawing\Graphics\EnumerateMetafileProc $callback)
     * @method void EnumerateMetafile(\System\Drawing\Imaging\Metafile $metafile, \System\Drawing\PointF $destPoint, \System\Drawing\RectangleF $srcRect, \System\Drawing\GraphicsUnit $srcUnit, \System\Drawing\Graphics\EnumerateMetafileProc $callback, \System\IntPtr $callbackData)
     * @method void EnumerateMetafile(\System\Drawing\Imaging\Metafile $metafile, \System\Drawing\PointF $destPoint, \System\Drawing\RectangleF $srcRect, \System\Drawing\GraphicsUnit $unit, \System\Drawing\Graphics\EnumerateMetafileProc $callback, \System\IntPtr $callbackData, \System\Drawing\Imaging\ImageAttributes $imageAttr)
     * @method void EnumerateMetafile(\System\Drawing\Imaging\Metafile $metafile, array $destPoints, \System\Drawing\Graphics\EnumerateMetafileProc $callback)
     * @method void EnumerateMetafile(\System\Drawing\Imaging\Metafile $metafile, array $destPoints, \System\Drawing\Graphics\EnumerateMetafileProc $callback, \System\IntPtr $callbackData)
     * @method void EnumerateMetafile(\System\Drawing\Imaging\Metafile $metafile, array $destPoints, \System\Drawing\Graphics\EnumerateMetafileProc $callback, \System\IntPtr $callbackData, \System\Drawing\Imaging\ImageAttributes $imageAttr)
     * @method void EnumerateMetafile(\System\Drawing\Imaging\Metafile $metafile, array $destPoints, \System\Drawing\RectangleF $srcRect, \System\Drawing\GraphicsUnit $srcUnit, \System\Drawing\Graphics\EnumerateMetafileProc $callback)
     * @method void EnumerateMetafile(\System\Drawing\Imaging\Metafile $metafile, array $destPoints, \System\Drawing\RectangleF $srcRect, \System\Drawing\GraphicsUnit $srcUnit, \System\Drawing\Graphics\EnumerateMetafileProc $callback, \System\IntPtr $callbackData)
     * @method void EnumerateMetafile(\System\Drawing\Imaging\Metafile $metafile, array $destPoints, \System\Drawing\RectangleF $srcRect, \System\Drawing\GraphicsUnit $unit, \System\Drawing\Graphics\EnumerateMetafileProc $callback, \System\IntPtr $callbackData, \System\Drawing\Imaging\ImageAttributes $imageAttr)
     * @method void EnumerateMetafile(\System\Drawing\Imaging\Metafile $metafile, array $destPoints, \System\Drawing\Graphics\EnumerateMetafileProc $callback)
     * @method void EnumerateMetafile(\System\Drawing\Imaging\Metafile $metafile, array $destPoints, \System\Drawing\Graphics\EnumerateMetafileProc $callback, \System\IntPtr $callbackData)
     * @method void EnumerateMetafile(\System\Drawing\Imaging\Metafile $metafile, array $destPoints, \System\Drawing\Graphics\EnumerateMetafileProc $callback, \System\IntPtr $callbackData, \System\Drawing\Imaging\ImageAttributes $imageAttr)
     * @method void EnumerateMetafile(\System\Drawing\Imaging\Metafile $metafile, array $destPoints, \System\Drawing\Rectangle $srcRect, \System\Drawing\GraphicsUnit $srcUnit, \System\Drawing\Graphics\EnumerateMetafileProc $callback)
     * @method void EnumerateMetafile(\System\Drawing\Imaging\Metafile $metafile, array $destPoints, \System\Drawing\Rectangle $srcRect, \System\Drawing\GraphicsUnit $srcUnit, \System\Drawing\Graphics\EnumerateMetafileProc $callback, \System\IntPtr $callbackData)
     * @method void EnumerateMetafile(\System\Drawing\Imaging\Metafile $metafile, array $destPoints, \System\Drawing\Rectangle $srcRect, \System\Drawing\GraphicsUnit $unit, \System\Drawing\Graphics\EnumerateMetafileProc $callback, \System\IntPtr $callbackData, \System\Drawing\Imaging\ImageAttributes $imageAttr)
     * @method void EnumerateMetafile(\System\Drawing\Imaging\Metafile $metafile, \System\Drawing\Rectangle $destRect, \System\Drawing\Graphics\EnumerateMetafileProc $callback)
     * @method void EnumerateMetafile(\System\Drawing\Imaging\Metafile $metafile, \System\Drawing\Rectangle $destRect, \System\Drawing\Graphics\EnumerateMetafileProc $callback, \System\IntPtr $callbackData)
     * @method void EnumerateMetafile(\System\Drawing\Imaging\Metafile $metafile, \System\Drawing\Rectangle $destRect, \System\Drawing\Graphics\EnumerateMetafileProc $callback, \System\IntPtr $callbackData, \System\Drawing\Imaging\ImageAttributes $imageAttr)
     * @method void EnumerateMetafile(\System\Drawing\Imaging\Metafile $metafile, \System\Drawing\Rectangle $destRect, \System\Drawing\Rectangle $srcRect, \System\Drawing\GraphicsUnit $srcUnit, \System\Drawing\Graphics\EnumerateMetafileProc $callback)
     * @method void EnumerateMetafile(\System\Drawing\Imaging\Metafile $metafile, \System\Drawing\Rectangle $destRect, \System\Drawing\Rectangle $srcRect, \System\Drawing\GraphicsUnit $srcUnit, \System\Drawing\Graphics\EnumerateMetafileProc $callback, \System\IntPtr $callbackData)
     * @method void EnumerateMetafile(\System\Drawing\Imaging\Metafile $metafile, \System\Drawing\Rectangle $destRect, \System\Drawing\Rectangle $srcRect, \System\Drawing\GraphicsUnit $unit, \System\Drawing\Graphics\EnumerateMetafileProc $callback, \System\IntPtr $callbackData, \System\Drawing\Imaging\ImageAttributes $imageAttr)
     * @method void EnumerateMetafile(\System\Drawing\Imaging\Metafile $metafile, \System\Drawing\RectangleF $destRect, \System\Drawing\Graphics\EnumerateMetafileProc $callback)
     * @method void EnumerateMetafile(\System\Drawing\Imaging\Metafile $metafile, \System\Drawing\RectangleF $destRect, \System\Drawing\Graphics\EnumerateMetafileProc $callback, \System\IntPtr $callbackData)
     * @method void EnumerateMetafile(\System\Drawing\Imaging\Metafile $metafile, \System\Drawing\RectangleF $destRect, \System\Drawing\Graphics\EnumerateMetafileProc $callback, \System\IntPtr $callbackData, \System\Drawing\Imaging\ImageAttributes $imageAttr)
     * @method void EnumerateMetafile(\System\Drawing\Imaging\Metafile $metafile, \System\Drawing\RectangleF $destRect, \System\Drawing\RectangleF $srcRect, \System\Drawing\GraphicsUnit $srcUnit, \System\Drawing\Graphics\EnumerateMetafileProc $callback)
     * @method void EnumerateMetafile(\System\Drawing\Imaging\Metafile $metafile, \System\Drawing\RectangleF $destRect, \System\Drawing\RectangleF $srcRect, \System\Drawing\GraphicsUnit $srcUnit, \System\Drawing\Graphics\EnumerateMetafileProc $callback, \System\IntPtr $callbackData)
     * @method void EnumerateMetafile(\System\Drawing\Imaging\Metafile $metafile, \System\Drawing\RectangleF $destRect, \System\Drawing\RectangleF $srcRect, \System\Drawing\GraphicsUnit $unit, \System\Drawing\Graphics\EnumerateMetafileProc $callback, \System\IntPtr $callbackData, \System\Drawing\Imaging\ImageAttributes $imageAttr)
     * @method void ExcludeClip(\System\Drawing\Region $region)
     * @method void FillClosedCurve(\System\Drawing\Brush $brush, array $points, \System\Drawing\Drawing2D\FillMode $fillmode)
     * @method void FillClosedCurve(\System\Drawing\Brush $brush, array $points, \System\Drawing\Drawing2D\FillMode $fillmode, float $tension)
     * @method void FillClosedCurve(\System\Drawing\Brush $brush, array $points)
     * @method void FillClosedCurve(\System\Drawing\Brush $brush, array $points, \System\Drawing\Drawing2D\FillMode $fillmode)
     * @method void FillClosedCurve(\System\Drawing\Brush $brush, array $points, \System\Drawing\Drawing2D\FillMode $fillmode, float $tension)
     * @method void FillEllipse(\System\Drawing\Brush $brush, \System\Drawing\RectangleF $rect)
     * @method void FillEllipse(\System\Drawing\Brush $brush, int $x, int $y, int $width, int $height)
     * @method void FillEllipse(\System\Drawing\Brush $brush, float $x, float $y, float $width, float $height)
     * @method void FillPie(\System\Drawing\Brush $brush, int $x, int $y, int $width, int $height, int $startAngle, int $sweepAngle)
     * @method void FillPie(\System\Drawing\Brush $brush, float $x, float $y, float $width, float $height, float $startAngle, float $sweepAngle)
     * @method void FillPolygon(\System\Drawing\Brush $brush, array $points, \System\Drawing\Drawing2D\FillMode $fillMode)
     * @method void FillPolygon(\System\Drawing\Brush $brush, array $points)
     * @method void FillPolygon(\System\Drawing\Brush $brush, array $points, \System\Drawing\Drawing2D\FillMode $fillMode)
     * @method void FillRectangle(\System\Drawing\Brush $brush, \System\Drawing\RectangleF $rect)
     * @method void FillRectangle(\System\Drawing\Brush $brush, int $x, int $y, int $width, int $height)
     * @method void FillRectangle(\System\Drawing\Brush $brush, float $x, float $y, float $width, float $height)
     * @method void FillRectangles(\System\Drawing\Brush $brush, array $rects)
     * @method void Flush(\System\Drawing\Drawing2D\FlushIntention $intention)
     * @method \System\Drawing\Graphics FromHdc(\System\IntPtr $hdc, \System\IntPtr $hdevice)
     * @method void IntersectClip(\System\Drawing\RectangleF $rect)
     * @method void IntersectClip(\System\Drawing\Region $region)
     * @method bool IsVisible(\System\Drawing\PointF $point)
     * @method bool IsVisible(\System\Drawing\Rectangle $rect)
     * @method bool IsVisible(\System\Drawing\RectangleF $rect)
     * @method bool IsVisible(int $x, int $y)
     * @method bool IsVisible(int $x, int $y, int $width, int $height)
     * @method bool IsVisible(float $x, float $y)
     * @method bool IsVisible(float $x, float $y, float $width, float $height)
     * @method \System\Drawing\SizeF MeasureString(string $text, \System\Drawing\Font $font, \System\Drawing\PointF $origin, \System\Drawing\StringFormat $stringFormat)
     * @method \System\Drawing\SizeF MeasureString(string $text, \System\Drawing\Font $font, \System\Drawing\SizeF $layoutArea)
     * @method \System\Drawing\SizeF MeasureString(string $text, \System\Drawing\Font $font, \System\Drawing\SizeF $layoutArea, \System\Drawing\StringFormat $stringFormat)
     * @method \System\Drawing\SizeF MeasureString(string $text, \System\Drawing\Font $font, int $width)
     * @method \System\Drawing\SizeF MeasureString(string $text, \System\Drawing\Font $font, int $width, \System\Drawing\StringFormat $format)
     * @method void MultiplyTransform(\System\Drawing\Drawing2D\Matrix $matrix, \System\Drawing\Drawing2D\MatrixOrder $order)
     * @method void ReleaseHdc(\System\IntPtr $hdc)
     * @method void RotateTransform(float $angle, \System\Drawing\Drawing2D\MatrixOrder $order)
     * @method void ScaleTransform(float $sx, float $sy, \System\Drawing\Drawing2D\MatrixOrder $order)
     * @method void SetClip(\System\Drawing\Drawing2D\GraphicsPath $path, \System\Drawing\Drawing2D\CombineMode $combineMode)
     * @method void SetClip(\System\Drawing\Graphics $g)
     * @method void SetClip(\System\Drawing\Graphics $g, \System\Drawing\Drawing2D\CombineMode $combineMode)
     * @method void SetClip(\System\Drawing\Rectangle $rect)
     * @method void SetClip(\System\Drawing\Rectangle $rect, \System\Drawing\Drawing2D\CombineMode $combineMode)
     * @method void SetClip(\System\Drawing\RectangleF $rect)
     * @method void SetClip(\System\Drawing\RectangleF $rect, \System\Drawing\Drawing2D\CombineMode $combineMode)
     * @method void SetClip(\System\Drawing\Region $region, \System\Drawing\Drawing2D\CombineMode $combineMode)
     * @method void TransformPoints(\System\Drawing\Drawing2D\CoordinateSpace $destSpace, \System\Drawing\Drawing2D\CoordinateSpace $srcSpace, array $pts)
     * @method void TranslateClip(float $dx, float $dy)
     * @method void TranslateTransform(float $dx, float $dy, \System\Drawing\Drawing2D\MatrixOrder $order)
     */
    /**
     * @param array $data
     * @return void
     */
    public function AddMetafileComment($data) {}

    /**
     * @return \System\Drawing\Drawing2D\GraphicsContainer
     */
    public function BeginContainer() {}

    /**
     * @param \System\Drawing\Color $color
     * @return void
     */
    public function Clear($color) {}

    /**
     * @param \System\Drawing\Point $upperLeftSource
     * @param \System\Drawing\Point $upperLeftDestination
     * @param \System\Drawing\Size $blockRegionSize
     * @return void
     */
    public function CopyFromScreen($upperLeftSource, $upperLeftDestination, $blockRegionSize) {}

    /**
     * @return void
     */
    public function Dispose() {}

    /**
     * @param \System\Drawing\Pen $pen
     * @param \System\Drawing\Rectangle $rect
     * @param float $startAngle
     * @param float $sweepAngle
     * @return void
     */
    public function DrawArc($pen, $rect, $startAngle, $sweepAngle) {}

    /**
     * @param \System\Drawing\Pen $pen
     * @param \System\Drawing\Point $pt1
     * @param \System\Drawing\Point $pt2
     * @param \System\Drawing\Point $pt3
     * @param \System\Drawing\Point $pt4
     * @return void
     */
    public function DrawBezier($pen, $pt1, $pt2, $pt3, $pt4) {}

    /**
     * @param \System\Drawing\Pen $pen
     * @param array $points
     * @return void
     */
    public function DrawBeziers($pen, $points) {}

    /**
     * @param \System\Drawing\Pen $pen
     * @param array $points
     * @return void
     */
    public function DrawClosedCurve($pen, $points) {}

    /**
     * @param \System\Drawing\Pen $pen
     * @param array $points
     * @return void
     */
    public function DrawCurve($pen, $points) {}

    /**
     * @param \System\Drawing\Pen $pen
     * @param \System\Drawing\Rectangle $rect
     * @return void
     */
    public function DrawEllipse($pen, $rect) {}

    /**
     * @param \System\Drawing\Icon $icon
     * @param \System\Drawing\Rectangle $targetRect
     * @return void
     */
    public function DrawIcon($icon, $targetRect) {}

    /**
     * @param \System\Drawing\Icon $icon
     * @param \System\Drawing\Rectangle $targetRect
     * @return void
     */
    public function DrawIconUnstretched($icon, $targetRect) {}

    /**
     * @param \System\Drawing\Image $image
     * @param \System\Drawing\Point $point
     * @return void
     */
    public function DrawImage($image, $point) {}

    /**
     * @param \System\Drawing\Image $image
     * @param \System\Drawing\Point $point
     * @return void
     */
    public function DrawImageUnscaled($image, $point) {}

    /**
     * @param \System\Drawing\Image $image
     * @param \System\Drawing\Rectangle $rect
     * @return void
     */
    public function DrawImageUnscaledAndClipped($image, $rect) {}

    /**
     * @param \System\Drawing\Pen $pen
     * @param \System\Drawing\Point $pt1
     * @param \System\Drawing\Point $pt2
     * @return void
     */
    public function DrawLine($pen, $pt1, $pt2) {}

    /**
     * @param \System\Drawing\Pen $pen
     * @param array $points
     * @return void
     */
    public function DrawLines($pen, $points) {}

    /**
     * @param \System\Drawing\Pen $pen
     * @param \System\Drawing\Drawing2D\GraphicsPath $path
     * @return void
     */
    public function DrawPath($pen, $path) {}

    /**
     * @param \System\Drawing\Pen $pen
     * @param \System\Drawing\Rectangle $rect
     * @param float $startAngle
     * @param float $sweepAngle
     * @return void
     */
    public function DrawPie($pen, $rect, $startAngle, $sweepAngle) {}

    /**
     * @param \System\Drawing\Pen $pen
     * @param array $points
     * @return void
     */
    public function DrawPolygon($pen, $points) {}

    /**
     * @param \System\Drawing\Pen $pen
     * @param \System\Drawing\Rectangle $rect
     * @return void
     */
    public function DrawRectangle($pen, $rect) {}

    /**
     * @param \System\Drawing\Pen $pen
     * @param array $rects
     * @return void
     */
    public function DrawRectangles($pen, $rects) {}

    /**
     * @param string $s
     * @param \System\Drawing\Font $font
     * @param \System\Drawing\Brush $brush
     * @param \System\Drawing\PointF $point
     * @return void
     */
    public function DrawString($s, $font, $brush, $point) {}

    /**
     * @param \System\Drawing\Drawing2D\GraphicsContainer $container
     * @return void
     */
    public function EndContainer($container) {}

    /**
     * @param \System\Drawing\Imaging\Metafile $metafile
     * @param \System\Drawing\Point $destPoint
     * @param \System\Drawing\Graphics\EnumerateMetafileProc $callback
     * @return void
     */
    public function EnumerateMetafile($metafile, $destPoint, $callback) {}

    /**
     * @param \System\Drawing\Rectangle $rect
     * @return void
     */
    public function ExcludeClip($rect) {}

    /**
     * @param \System\Drawing\Brush $brush
     * @param array $points
     * @return void
     */
    public function FillClosedCurve($brush, $points) {}

    /**
     * @param \System\Drawing\Brush $brush
     * @param \System\Drawing\Rectangle $rect
     * @return void
     */
    public function FillEllipse($brush, $rect) {}

    /**
     * @param \System\Drawing\Brush $brush
     * @param \System\Drawing\Drawing2D\GraphicsPath $path
     * @return void
     */
    public function FillPath($brush, $path) {}

    /**
     * @param \System\Drawing\Brush $brush
     * @param \System\Drawing\Rectangle $rect
     * @param float $startAngle
     * @param float $sweepAngle
     * @return void
     */
    public function FillPie($brush, $rect, $startAngle, $sweepAngle) {}

    /**
     * @param \System\Drawing\Brush $brush
     * @param array $points
     * @return void
     */
    public function FillPolygon($brush, $points) {}

    /**
     * @param \System\Drawing\Brush $brush
     * @param \System\Drawing\Rectangle $rect
     * @return void
     */
    public function FillRectangle($brush, $rect) {}

    /**
     * @param \System\Drawing\Brush $brush
     * @param array $rects
     * @return void
     */
    public function FillRectangles($brush, $rects) {}

    /**
     * @param \System\Drawing\Brush $brush
     * @param \System\Drawing\Region $region
     * @return void
     */
    public function FillRegion($brush, $region) {}

    /**
     * @return void
     */
    public function Flush() {}

    /**
     * @param \System\IntPtr $hdc
     * @return \System\Drawing\Graphics
     */
    public static function FromHdc($hdc) {}

    /**
     * @param \System\IntPtr $hdc
     * @return \System\Drawing\Graphics
     */
    public static function FromHdcInternal($hdc) {}

    /**
     * @param \System\IntPtr $hwnd
     * @return \System\Drawing\Graphics
     */
    public static function FromHwnd($hwnd) {}

    /**
     * @param \System\IntPtr $hwnd
     * @return \System\Drawing\Graphics
     */
    public static function FromHwndInternal($hwnd) {}

    /**
     * @param \System\Drawing\Image $image
     * @return \System\Drawing\Graphics
     */
    public static function FromImage($image) {}

    /**
     * @return \System\Object
     */
    public function GetContextInfo() {}

    /**
     * @return \System\IntPtr
     */
    public static function GetHalftonePalette() {}

    /**
     * @return \System\IntPtr
     */
    public function GetHdc() {}

    /**
     * @param \System\Drawing\Color $color
     * @return \System\Drawing\Color
     */
    public function GetNearestColor($color) {}

    /**
     * @param \System\Drawing\Rectangle $rect
     * @return void
     */
    public function IntersectClip($rect) {}

    /**
     * @param \System\Drawing\Point $point
     * @return bool
     */
    public function IsVisible($point) {}

    /**
     * @param string $text
     * @param \System\Drawing\Font $font
     * @param \System\Drawing\RectangleF $layoutRect
     * @param \System\Drawing\StringFormat $stringFormat
     * @return array
     */
    public function MeasureCharacterRanges($text, $font, $layoutRect, $stringFormat) {}

    /**
     * @param string $text
     * @param \System\Drawing\Font $font
     * @return \System\Drawing\SizeF
     */
    public function MeasureString($text, $font) {}

    /**
     * @param \System\Drawing\Drawing2D\Matrix $matrix
     * @return void
     */
    public function MultiplyTransform($matrix) {}

    /**
     * @return void
     */
    public function ReleaseHdc() {}

    /**
     * @param \System\IntPtr $hdc
     * @return void
     */
    public function ReleaseHdcInternal($hdc) {}

    /**
     * @return void
     */
    public function ResetClip() {}

    /**
     * @return void
     */
    public function ResetTransform() {}

    /**
     * @param \System\Drawing\Drawing2D\GraphicsState $gstate
     * @return void
     */
    public function Restore($gstate) {}

    /**
     * @param float $angle
     * @return void
     */
    public function RotateTransform($angle) {}

    /**
     * @return \System\Drawing\Drawing2D\GraphicsState
     */
    public function Save() {}

    /**
     * @param float $sx
     * @param float $sy
     * @return void
     */
    public function ScaleTransform($sx, $sy) {}

    /**
     * @param \System\Drawing\Drawing2D\GraphicsPath $path
     * @return void
     */
    public function SetClip($path) {}

    /**
     * @param \System\Drawing\Drawing2D\CoordinateSpace $destSpace
     * @param \System\Drawing\Drawing2D\CoordinateSpace $srcSpace
     * @param array $pts
     * @return void
     */
    public function TransformPoints($destSpace, $srcSpace, $pts) {}

    /**
     * @param int $dx
     * @param int $dy
     * @return void
     */
    public function TranslateClip($dx, $dy) {}

    /**
     * @param float $dx
     * @param float $dy
     * @return void
     */
    public function TranslateTransform($dx, $dy) {}

}
