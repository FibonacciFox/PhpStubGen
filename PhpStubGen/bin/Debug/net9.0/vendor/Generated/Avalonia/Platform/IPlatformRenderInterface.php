<?php
declare(strict_types=1);

namespace Avalonia\Platform;

/**
 * Stub generated from .NET type Avalonia.Platform.IPlatformRenderInterface
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines the main platform-specific interface for the rendering subsystem.
 */
interface IPlatformRenderInterface
{
    /**
     * @property bool $SupportsIndividualRoundRects Gets a value indicating whether the platform directly supports rectangles with rounded corners.
     * @property \Avalonia\Platform\AlphaFormat $DefaultAlphaFormat Default  used on this platform.
     * @property \Avalonia\Platform\PixelFormat $DefaultPixelFormat Default  used on this platform.
     * @property bool $SupportsRegions
     */
    /**
     * Creates an ellipse geometry implementation.
     * @param \Avalonia\Rect $rect The bounds of the ellipse.
     * @return \Avalonia\Platform\IGeometryImpl An ellipse geometry.
     */
    public function CreateEllipseGeometry($rect);

    /**
     * Creates a line geometry implementation.
     * @param \Avalonia\Point $p1 The start of the line.
     * @param \Avalonia\Point $p2 The end of the line.
     * @return \Avalonia\Platform\IGeometryImpl A line geometry.
     */
    public function CreateLineGeometry($p1, $p2);

    /**
     * Creates a rectangle geometry implementation.
     * @param \Avalonia\Rect $rect The bounds of the rectangle.
     * @return \Avalonia\Platform\IGeometryImpl A rectangle.
     */
    public function CreateRectangleGeometry($rect);

    /**
     * Creates a stream geometry implementation.
     * @return \Avalonia\Platform\IStreamGeometryImpl An .
     */
    public function CreateStreamGeometry();

    /**
     * Creates a geometry group implementation.
     * @param \Avalonia\Media\GeometryCombineMode $combineMode The combine mode
     * @param \Avalonia\Platform\IGeometryImpl $g1 The first geometry.
     * @param \Avalonia\Platform\IGeometryImpl $g2 The second geometry.
     * @return \Avalonia\Platform\IGeometryImpl A combined geometry.
     */
    public function CreateCombinedGeometry($combineMode, $g1, $g2);

    /**
     * Created a geometry implementation for the glyph run.
     * @param \Avalonia\Media\GlyphRun $glyphRun The glyph run to build a geometry from.
     * @return \Avalonia\Platform\IGeometryImpl The geometry returned contains the combined geometry of all glyphs in the glyph run.
     */
    public function BuildGlyphRunGeometry($glyphRun);

    /**
     * Creates a render target bitmap implementation.
     * @param \Avalonia\PixelSize $size The size of the bitmap in device pixels.
     * @param \Avalonia\Vector $dpi The DPI of the bitmap.
     * @return \Avalonia\Platform\IRenderTargetBitmapImpl An .
     */
    public function CreateRenderTargetBitmap($size, $dpi);

    /**
     * Creates a writeable bitmap implementation.
     * @param \Avalonia\PixelSize $size The size of the bitmap in device pixels.
     * @param \Avalonia\Vector $dpi The DPI of the bitmap.
     * @param \Avalonia\Platform\PixelFormat $format Pixel format.
     * @param \Avalonia\Platform\AlphaFormat $alphaFormat Alpha format .
     * @return \Avalonia\Platform\IWriteableBitmapImpl An .
     */
    public function CreateWriteableBitmap($size, $dpi, $format, $alphaFormat);

    /**
     * Loads a bitmap implementation from a file..
     * @param string $fileName The filename of the bitmap.
     * @return \Avalonia\Platform\IBitmapImpl An .
     */
    public function LoadBitmap($fileName);

    /**
     * Loads a WriteableBitmap implementation from a stream to a specified width maintaining aspect ratio.
     * @param \System\IO\Stream $stream The stream to read the bitmap from.
     * @param int $width The desired width of the resulting bitmap.
     * @param \Avalonia\Media\Imaging\BitmapInterpolationMode $interpolationMode The  to use should resizing be required.
     * @return \Avalonia\Platform\IWriteableBitmapImpl An .
     */
    public function LoadWriteableBitmapToWidth($stream, $width, $interpolationMode = null);

    /**
     * Loads a WriteableBitmap implementation from a stream to a specified height maintaining aspect ratio.
     * @param \System\IO\Stream $stream The stream to read the bitmap from.
     * @param int $height The desired height of the resulting bitmap.
     * @param \Avalonia\Media\Imaging\BitmapInterpolationMode $interpolationMode The  to use should resizing be required.
     * @return \Avalonia\Platform\IWriteableBitmapImpl An .
     */
    public function LoadWriteableBitmapToHeight($stream, $height, $interpolationMode = null);

    /**
     * Loads a WriteableBitmap implementation from a file.
     * @param string $fileName The filename of the bitmap.
     * @return \Avalonia\Platform\IWriteableBitmapImpl An .
     */
    public function LoadWriteableBitmap($fileName);

    /**
     * Loads a bitmap implementation from a stream to a specified width maintaining aspect ratio.
     * @param \System\IO\Stream $stream The stream to read the bitmap from.
     * @param int $width The desired width of the resulting bitmap.
     * @param \Avalonia\Media\Imaging\BitmapInterpolationMode $interpolationMode The  to use should resizing be required.
     * @return \Avalonia\Platform\IBitmapImpl An .
     */
    public function LoadBitmapToWidth($stream, $width, $interpolationMode = null);

    /**
     * Loads a bitmap implementation from a stream to a specified height maintaining aspect ratio.
     * @param \System\IO\Stream $stream The stream to read the bitmap from.
     * @param int $height The desired height of the resulting bitmap.
     * @param \Avalonia\Media\Imaging\BitmapInterpolationMode $interpolationMode The  to use should resizing be required.
     * @return \Avalonia\Platform\IBitmapImpl An .
     */
    public function LoadBitmapToHeight($stream, $height, $interpolationMode = null);

    /**
     * @param \Avalonia\Platform\IBitmapImpl $bitmapImpl
     * @param \Avalonia\PixelSize $destinationSize
     * @param \Avalonia\Media\Imaging\BitmapInterpolationMode $interpolationMode
     * @return \Avalonia\Platform\IBitmapImpl
     */
    public function ResizeBitmap($bitmapImpl, $destinationSize, $interpolationMode = null);

    /**
     * Creates a backend-specific object using a low-level API graphics context
     * @param \Avalonia\Platform\IPlatformGraphicsContext $graphicsApiContext An underlying low-level graphics context (e. g. wrapped OpenGL context, Vulkan device, D3DDevice, etc)
     * @return \Avalonia\Platform\IPlatformRenderInterfaceContext
     */
    public function CreateBackendContext($graphicsApiContext);

    /**
     * @param \Avalonia\Platform\PixelFormat $format
     * @return bool
     */
    public function IsSupportedBitmapPixelFormat($format);

    /**
     * @return \Avalonia\Platform\IPlatformRenderInterfaceRegion
     */
    public function CreateRegion();

    /**
     * @method \Avalonia\Platform\IBitmapImpl LoadBitmap(\System\IO\Stream $stream)
     * @method \Avalonia\Platform\IBitmapImpl LoadBitmap(\Avalonia\Platform\PixelFormat $format, \Avalonia\Platform\AlphaFormat $alphaFormat, \System\IntPtr $data, \Avalonia\PixelSize $size, \Avalonia\Vector $dpi, int $stride)
     * @method \Avalonia\Platform\IWriteableBitmapImpl LoadWriteableBitmap(\System\IO\Stream $stream)
     */
}
