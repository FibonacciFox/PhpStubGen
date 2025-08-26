<?php
declare(strict_types=1);

namespace Peachpie\Library\Graphics;

/**
 * Stub generated from .NET type Peachpie.Library.Graphics.PhpGd2
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class PhpGd2
{
    /**
     * @method int imagecolortransparent(\Pchp\Core\PhpResource $im, int $col)
     * @method bool imageresolution(\Pchp\Core\PhpResource $image, int $res_x, int $res_y)
     * @method bool imageresolution(\Pchp\Core\PhpResource $image, int $res_x)
     */
    /**
     * Retrieve information about the currently installed GD library
     * @return \Pchp\Core\PhpArray
     */
    public static function gd_info() {}

    /**
     * Return the types of images supported in a bitfield of IMG_* constants.
     * @return int
     */
    public static function imagetypes() {}

    /**
     * Copy and resize part of an image using resampling to help ensure clarity.
     * @param \Pchp\Core\PhpResource $dst_im
     * @param \Pchp\Core\PhpResource $src_im
     * @param int $dst_x
     * @param int $dst_y
     * @param int $src_x
     * @param int $src_y
     * @param int $dst_w
     * @param int $dst_h
     * @param int $src_w
     * @param int $src_h
     * @return bool
     */
    public static function imagecopyresampled($dst_im, $src_im, $dst_x, $dst_y, $src_x, $src_y, $dst_w, $dst_h, $src_w, $src_h) {}

    /**
     * Copy and resize part of an image.
     * @param \Pchp\Core\PhpResource $dst_im
     * @param \Pchp\Core\PhpResource $src_im
     * @param int $dst_x
     * @param int $dst_y
     * @param int $src_x
     * @param int $src_y
     * @param int $dst_w
     * @param int $dst_h
     * @param int $src_w
     * @param int $src_h
     * @return bool
     */
    public static function imagecopyresized($dst_im, $src_im, $dst_x, $dst_y, $src_x, $src_y, $dst_w, $dst_h, $src_w, $src_h) {}

    /**
     * Create a new image
     * @param int $x_size
     * @param int $y_size
     * @return \Pchp\Core\PhpResource
     */
    public static function imagecreate($x_size, $y_size) {}

    /**
     * Create a new true color image
     * @param int $x_size
     * @param int $y_size
     * @return \Pchp\Core\PhpResource
     */
    public static function imagecreatetruecolor($x_size, $y_size) {}

    /**
     * Create a new image from the image stream in the string
     * @param array $image
     * @return \Pchp\Core\PhpResource
     */
    public static function imagecreatefromstring($image) {}

    /**
     * Create a new image from GD file or URL.
     * @param \Pchp\Core\Context $ctx
     * @param string $filename
     * @return \Pchp\Core\PhpResource
     */
    public static function imagecreatefromgd($ctx, $filename) {}

    /**
     * Create a new image from GD2 file or URL.
     * @param \Pchp\Core\Context $ctx
     * @param string $filename
     * @return \Pchp\Core\PhpResource
     */
    public static function imagecreatefromgd2($ctx, $filename) {}

    /**
     * Create a new image from a given part of GD2 file or URL.
     * @param \Pchp\Core\Context $ctx
     * @param string $filename
     * @param int $srcX
     * @param int $srcY
     * @param int $width
     * @param int $height
     * @return \Pchp\Core\PhpResource
     */
    public static function imagecreatefromgd2part($ctx, $filename, $srcX, $srcY, $width, $height) {}

    /**
     * Create a new image from GIF file or URL.
     * @param \Pchp\Core\Context $ctx
     * @param string $filename
     * @return \Pchp\Core\PhpResource
     */
    public static function imagecreatefromgif($ctx, $filename) {}

    /**
     * Create a new image from JPEG file or URL.
     * @param \Pchp\Core\Context $ctx
     * @param string $filename
     * @return \Pchp\Core\PhpResource
     */
    public static function imagecreatefromjpeg($ctx, $filename) {}

    /**
     * Create a new image from PNG file or URL.
     * @param \Pchp\Core\Context $ctx
     * @param string $filename
     * @return \Pchp\Core\PhpResource
     */
    public static function imagecreatefrompng($ctx, $filename) {}

    /**
     * Create a new image from WBMP file or URL.
     * @param \Pchp\Core\Context $ctx
     * @param string $filename
     * @return \Pchp\Core\PhpResource
     */
    public static function imagecreatefromwbmp($ctx, $filename) {}

    /**
     * Create a new image from XBM file or URL.
     * @param \Pchp\Core\Context $ctx
     * @param string $filename
     * @return \Pchp\Core\PhpResource
     */
    public static function imagecreatefromxbm($ctx, $filename) {}

    /**
     * Create a new image from XPM file or URL.
     * @param \Pchp\Core\Context $ctx
     * @param string $filename
     * @return \Pchp\Core\PhpResource
     */
    public static function imagecreatefromxpm($ctx, $filename) {}

    /**
     * Destroy an image
     * @param \Pchp\Core\PhpResource $im
     * @return bool
     */
    public static function imagedestroy($im) {}

    /**
     * Gets image width.
     * @param \Pchp\Core\PhpResource $im
     * @return int
     */
    public static function imagesx($im) {}

    /**
     * Gets image height.
     * @param \Pchp\Core\PhpResource $im
     * @return int
     */
    public static function imagesy($im) {}

    /**
     * Turn alpha blending mode on or off for the given image
     * @param \Pchp\Core\PhpResource $im
     * @param bool $blendmode
     * @return bool
     */
    public static function imagealphablending($im, $blendmode) {}

    /**
     * return true if the image uses truecolor
     * @param \Pchp\Core\PhpResource $im
     * @return bool
     */
    public static function imageistruecolor($im) {}

    /**
     * Allocate a color for an image
     * @param \Pchp\Core\PhpResource $im
     * @param int $red
     * @param int $green
     * @param int $blue
     * @return int
     */
    public static function imagecolorallocate($im, $red, $green, $blue) {}

    /**
     * Allocate a color with an alpha level.  Works for true color and palette based images.
     * @param \Pchp\Core\PhpResource $im
     * @param int $red
     * @param int $green
     * @param int $blue
     * @param int $alpha
     * @return int
     */
    public static function imagecolorallocatealpha($im, $red, $green, $blue, $alpha) {}

    /**
     * Draws a pixel at the specified coordinate.
     * @param \Pchp\Core\PhpResource $im
     * @param int $x
     * @param int $y
     * @param int $color
     * @return bool
     */
    public static function imagesetpixel($im, $x, $y, $color) {}

    /**
     * Returns the index of the color of the pixel at the specified location in the image specified by image.
     * @param \Pchp\Core\PhpResource $im
     * @param int $x
     * @param int $y
     * @return int
     */
    public static function imagecolorat($im, $x, $y) {}

    /**
     * Enable or disable interlace.
     * @param \Pchp\Core\PhpResource $image
     * @param bool $interlace
     * @return int
     */
    public static function imageinterlace($image, $interlace = null) {}

    /**
     * Should antialias functions be used or not.
     * @param \Pchp\Core\PhpResource $image
     * @param bool $enabled
     * @return bool
     */
    public static function imageantialias($image, $enabled) {}

    /**
     * Applies a filter to an image.
     * @param \Pchp\Core\PhpResource $image
     * @param \Peachpie\Library\Graphics\PhpGd2\FilterTypes $filtertype
     * @param int $arg1
     * @param int $arg2
     * @param int $arg3
     * @param int $arg4
     * @return bool
     */
    public static function imagefilter($image, $filtertype, $arg1 = null, $arg2 = null, $arg3 = null, $arg4 = null) {}

    /**
     * Include alpha channel to a saved image
     * @param \Pchp\Core\PhpResource $im
     * @param bool $on
     * @return bool
     */
    public static function imagesavealpha($im, $on) {}

    /**
     * Rotates the image image using the given angle in degrees. The center of rotation is the center of the image, and the rotated image may have different dimensions than the original image.
     * @param \Pchp\Core\PhpResource $im
     * @param float $angle
     * @param int $bgcolor
     * @param bool $ignore_transparent
     * @return \Pchp\Core\PhpResource
     */
    public static function imagerotate($im, $angle, $bgcolor, $ignore_transparent = null) {}

    /**
     * Draw a rectangle
     * @param \Pchp\Core\PhpResource $im
     * @param int $x1
     * @param int $y1
     * @param int $x2
     * @param int $y2
     * @param int $col
     * @return bool
     */
    public static function imagerectangle($im, $x1, $y1, $x2, $y2, $col) {}

    /**
     * Draw a filled rectangle
     * @param \Pchp\Core\PhpResource $im
     * @param int $x1
     * @param int $y1
     * @param int $x2
     * @param int $y2
     * @param int $col
     * @return bool
     */
    public static function imagefilledrectangle($im, $x1, $y1, $x2, $y2, $col) {}

    /**
     * Set the tile image to $tile when filling $image with the "IMG_COLOR_TILED" color
     * @param \Pchp\Core\PhpResource $image
     * @param \Pchp\Core\PhpResource $tile
     * @return bool
     */
    public static function imagesettile($image, $tile) {}

    /**
     * Write text to the image using a TrueType font
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\PhpResource $im
     * @param float $size
     * @param float $angle
     * @param int $x
     * @param int $y
     * @param int $color
     * @param string $font_file
     * @param string $text
     * @return \Pchp\Core\PhpArray
     */
    public static function imagettftext($ctx, $im, $size, $angle, $x, $y, $color, $font_file, $text) {}

    /**
     * Give the bounding box of a markerName using fonts via freetype2
     * @param \Pchp\Core\Context $ctx
     * @param float $size
     * @param float $angle
     * @param string $font_file
     * @param string $text
     * @param \Pchp\Core\PhpArray $extrainfo
     * @return \Pchp\Core\PhpArray
     */
    public static function imageftbbox($ctx, $size, $angle, $font_file, $text, $extrainfo = null) {}

    /**
     * Give the bounding box of a markerName using fonts via freetype2
     * @param \Pchp\Core\Context $ctx
     * @param float $size
     * @param float $angle
     * @param string $font_file
     * @param string $text
     * @return \Pchp\Core\PhpArray
     */
    public static function imagettfbbox($ctx, $size, $angle, $font_file, $text) {}

    /**
     * Draws a line between the two given points.
     * @param \Pchp\Core\PhpResource $im
     * @param int $x1
     * @param int $y1
     * @param int $x2
     * @param int $y2
     * @param int $color
     * @return bool
     */
    public static function imageline($im, $x1, $y1, $x2, $y2, $color) {}

    /**
     * Copy a part of  onto  starting at the x,y coordinates src_x, src_y with a width of src_w and a height of src_h. The portion defined will be copied onto the x,y coordinates, dst_x and dst_y.
     * @param \Pchp\Core\PhpResource $dst_im
     * @param \Pchp\Core\PhpResource $src_im
     * @param int $dst_x
     * @param int $dst_y
     * @param int $src_x
     * @param int $src_y
     * @param int $src_w
     * @param int $src_h
     * @return bool
     */
    public static function imagecopy($dst_im, $src_im, $dst_x, $dst_y, $src_x, $src_y, $src_w, $src_h) {}

    /**
     * Merge one part of an image with another.
     * @param \Pchp\Core\PhpResource $dst_im
     * @param \Pchp\Core\PhpResource $src_im
     * @param int $dst_x
     * @param int $dst_y
     * @param int $src_x
     * @param int $src_y
     * @param int $src_w
     * @param int $src_h
     * @param int $pct
     * @return bool
     */
    public static function imagecopymerge($dst_im, $src_im, $dst_x, $dst_y, $src_x, $src_y, $src_w, $src_h, $pct) {}

    /**
     * Output WBMP image to browser or file
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\PhpResource $im
     * @param \Pchp\Core\PhpValue $to
     * @param int $threshold
     * @return bool
     */
    public static function image2wbmp($ctx, $im, $to = null, $threshold = null) {}

    /**
     * Output JPEG image to browser or a file.
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\PhpResource $im
     * @param \Pchp\Core\PhpValue $to
     * @param int $quality
     * @return bool
     */
    public static function imagejpeg($ctx, $im, $to = null, $quality = null) {}

    /**
     * Output GD image to browser or file
     * @param \Pchp\Core\PhpResource $im
     * @return bool
     */
    public static function imagegd($im) {}

    /**
     * Output GD2 image to browser or file
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\PhpResource $im
     * @param \Pchp\Core\PhpValue $to
     * @param int $chunk_size
     * @param int $type
     * @return bool
     */
    public static function imagegd2($ctx, $im, $to = null, $chunk_size = null, $type = null) {}

    /**
     * Output GIF image to browser or file
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\PhpResource $im
     * @param \Pchp\Core\PhpValue $to
     * @return bool
     */
    public static function imagegif($ctx, $im, $to = null) {}

    /**
     * Output PNG image to browser or file or a stream.
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\PhpResource $im
     * @param \Pchp\Core\PhpValue $to
     * @param int $quality
     * @param int $filters
     * @return bool
     */
    public static function imagepng($ctx, $im, $to = null, $quality = null, $filters = null) {}

    /**
     * Apply a 3x3 convolution matrix, using coefficient div and offset
     * @param \Pchp\Core\PhpResource $src_im
     * @param \Pchp\Core\PhpArray $matrix3x3
     * @param float $div
     * @param float $offset
     * @return \Pchp\Core\PhpResource
     */
    public static function imageconvolution($src_im, $matrix3x3, $div, $offset) {}

    /**
     * Define a color as transparent
     * @param \Pchp\Core\PhpResource $im
     * @return int
     */
    public static function imagecolortransparent($im) {}

    /**
     * Get the colors for an index
     * @param \Pchp\Core\PhpResource $im
     * @param int $col
     * @return \Pchp\Core\PhpArray
     */
    public static function imagecolorsforindex($im, $col) {}

    /**
     * Set the color for the specified palette index
     * @param \Pchp\Core\PhpResource $im
     * @param int $col
     * @param int $red
     * @param int $green
     * @param int $blue
     * @return void
     */
    public static function imagecolorset($im, $col, $red, $green, $blue) {}

    /**
     * Draw an ellipse
     * @param \Pchp\Core\PhpResource $im
     * @param int $cx
     * @param int $cy
     * @param int $w
     * @param int $h
     * @param int $col
     * @return bool
     */
    public static function imageellipse($im, $cx, $cy, $w, $h, $col) {}

    /**
     * Draw filled ellipse
     * @param \Pchp\Core\PhpResource $im
     * @param int $cx
     * @param int $cy
     * @param int $w
     * @param int $h
     * @param int $col
     * @return bool
     */
    public static function imagefilledellipse($im, $cx, $cy, $w, $h, $col) {}

    /**
     * Get the index of the specified color
     * @param \Pchp\Core\PhpResource $im
     * @param int $red
     * @param int $green
     * @param int $blue
     * @return int
     */
    public static function imagecolorexact($im, $red, $green, $blue) {}

    /**
     * Find exact match for colour with transparency
     * @param \Pchp\Core\PhpResource $im
     * @param int $red
     * @param int $green
     * @param int $blue
     * @param int $alpha
     * @return int
     */
    public static function imagecolorexactalpha($im, $red, $green, $blue, $alpha) {}

    /**
     * Makes the colors of the palette version of an image more closely match the true color version
     * @param \Pchp\Core\PhpResource $im1
     * @param \Pchp\Core\PhpResource $im2
     * @return bool
     */
    public static function imagecolormatch($im1, $im2) {}

    /**
     * Get the index of the specified color or its closest possible alternative
     * @param \Pchp\Core\PhpResource $im
     * @param int $red
     * @param int $green
     * @param int $blue
     * @return int
     */
    public static function imagecolorresolve($im, $red, $green, $blue) {}

    /**
     * Resolve/Allocate a colour with an alpha level.  Works for true colour and palette based images
     * @param \Pchp\Core\PhpResource $im
     * @param int $red
     * @param int $green
     * @param int $blue
     * @param int $alpha
     * @return int
     */
    public static function imagecolorresolvealpha($im, $red, $green, $blue, $alpha) {}

    /**
     * Draw a character horizontally
     * @param \Pchp\Core\PhpResource $image An image resource, returned by one of the image creation functions, such as imagecreatetruecolor().
     * @param int $font Can be 1, 2, 3, 4, 5 for built-in fonts in latin2 encoding (where higher numbers corresponding to larger fonts) or any of your own font identifiers registered with imageloadfont().
     * @param int $x x-coordinate of the start.
     * @param int $y y-coordinate of the start.
     * @param string $c The character to draw.
     * @param int $color A color identifier created with imagecolorallocate().
     * @return bool Returns TRUE on success or FALSE on failure.
     */
    public static function imagechar($image, $font, $x, $y, $c, $color) {}

    /**
     * Draw a character vertically
     * @param \Pchp\Core\PhpResource $image An image resource, returned by one of the image creation functions, such as imagecreatetruecolor().
     * @param int $font Can be 1, 2, 3, 4, 5 for built-in fonts in latin2 encoding (where higher numbers corresponding to larger fonts) or any of your own font identifiers registered with imageloadfont().
     * @param int $x x-coordinate of the start.
     * @param int $y y-coordinate of the start.
     * @param string $c The character to draw.
     * @param int $color A color identifier created with imagecolorallocate().
     * @return bool Returns TRUE on success or FALSE on failure.
     */
    public static function imagecharup($image, $font, $x, $y, $c, $color) {}

    /**
     * A function to write simple text to a gd2 image.  NOTICE: Only system font are supported (indexes 1-5). Loading custom fonts with loadfont is currently not supported.
     * @param \Pchp\Core\PhpResource $im
     * @param int $fontInd Font index - Only system fonts are supported currently, numbered 1-5. Anything higher than 5 will work as 5.
     * @param int $x
     * @param int $y
     * @param string $text
     * @param int $col Packed color number
     * @return bool
     */
    public static function imagestring($im, $fontInd, $x, $y, $text, $col) {}

    /**
     * Draw a string vertically
     * @param \Pchp\Core\PhpResource $im An image resource, returned by one of the image creation functions, such as imagecreatetruecolor().
     * @param int $fontInd Can be 1, 2, 3, 4, 5 for built-in fonts in latin2 encoding (where higher numbers corresponding to larger fonts) or any of your own font identifiers registered with imageloadfont().
     * @param int $x x-coordinate of the bottom left corner.
     * @param int $y y-coordinate of the bottom left corner.
     * @param string $text The string to be written.
     * @param int $col A color identifier created with imagecolorallocate().
     * @return bool Returns TRUE on success or FALSE on failure.
     */
    public static function imagestringup($im, $fontInd, $x, $y, $text, $col) {}

    /**
     * Returns the pixel width of a character in the specified font.
     * @param int $fontInd
     * @return int
     */
    public static function imagefontwidth($fontInd) {}

    /**
     * Returns the pixel height of a character in the specified font.
     * @param int $fontInd
     * @return int
     */
    public static function imagefontheight($fontInd) {}

    /**
     * Flood fill
     * @param \Pchp\Core\PhpResource $im
     * @param int $x
     * @param int $y
     * @param int $col
     * @return bool
     */
    public static function imagefill($im, $x, $y, $col) {}

    /**
     * Flood fill
     * @param \Pchp\Core\PhpResource $im
     * @param int $x
     * @param int $y
     * @param int $border
     * @param int $col
     * @return bool
     */
    public static function imagefilltoborder($im, $x, $y, $border, $col) {}

    /**
     * Draws an arc of circle centered at the given coordinates.
     * @param \Pchp\Core\PhpResource $image
     * @param int $cx
     * @param int $cy
     * @param int $width
     * @param int $height
     * @param int $start
     * @param int $end
     * @param int $color
     * @return bool
     */
    public static function imagearc($image, $cx, $cy, $width, $height, $start, $end, $color) {}

    /**
     * Draw a filled partial ellipse.
     * @param \Pchp\Core\PhpResource $im
     * @param int $cx
     * @param int $cy
     * @param int $w
     * @param int $h
     * @param int $s
     * @param int $e
     * @param int $col
     * @param \Peachpie\Library\Graphics\PhpGd2\FilledArcStyles $style
     * @return bool
     */
    public static function imagefilledarc($im, $cx, $cy, $w, $h, $s, $e, $col, $style) {}

    /**
     * Find out the number of colors in an image's palette
     * @param \Pchp\Core\PhpResource $im
     * @return int
     */
    public static function imagecolorstotal($im) {}

    /**
     * Convert a true colour image to a palette based image with a number of colours, optionally using dithering.
     * @param \Pchp\Core\PhpResource $im
     * @param bool $ditherFlag
     * @param int $colorsWanted
     * @return bool
     */
    public static function imagetruecolortopalette($im, $ditherFlag, $colorsWanted) {}

    /**
     * Draws a polygon.
     * @param \Pchp\Core\PhpResource $im
     * @param \Pchp\Core\PhpArray $point
     * @param int $num_points
     * @param int $col
     * @return bool
     */
    public static function imagepolygon($im, $point, $num_points, $col) {}

    /**
     * Draw a filled polygon
     * @param \Pchp\Core\PhpResource $im
     * @param \Pchp\Core\PhpArray $point
     * @param int $num_points
     * @param int $col
     * @return bool
     */
    public static function imagefilledpolygon($im, $point, $num_points, $col) {}

    /**
     * Draws an open polygon on the given image. Contrary to imagepolygon(), no line is drawn between the last and the first point.
     * @param \Pchp\Core\PhpResource $image An image resource, returned by one of the image creation functions.
     * @param \Pchp\Core\PhpArray $points An array containing the polygon's vertices.
     * @param int $num_points Total number of points (vertices), which must be at least 3.
     * @param int $color A color identifier created with imagecolorallocate().
     * @return bool Returns TRUE on success or FALSE on failure.
     */
    public static function imageopenpolygon($image, $points, $num_points, $color) {}

    /**
     * Flips an image using a given mode
     * @param \Pchp\Core\PhpResource $image An image resource, returned by one of the image creation functions, such as imagecreatetruecolor().
     * @param int $mode Flip mode, this can be one of the IMG_FLIP_* constants:
     * @return bool Returns TRUE on success or FALSE on failure.
     */
    public static function imageflip($image, $mode) {}

    /**
     * Crops an image to the given rectangular area and returns the resulting image. The given image is not modified.
     * @param \Pchp\Core\PhpResource $image An image resource, returned by one of the image creation functions, such as imagecreatetruecolor().
     * @param \Pchp\Core\PhpArray $rect The cropping rectangle as array with keys x, y, width and height.
     * @return \Pchp\Core\PhpResource Return cropped image resource on success or FALSE on failure.
     */
    public static function imagecrop($image, $rect) {}

    /**
     * Scale an image using the given new width and height
     * @param \Pchp\Core\PhpResource $image An image resource, returned by one of the image creation functions, such as imagecreatetruecolor().
     * @param int $new_width The width to scale the image to.
     * @param int $new_height The height to scale the image to.If omitted or negative, the aspect ratio will be preserved.
     * @param int $mode
     * @return \Pchp\Core\PhpResource Return the scaled image resource on success or FALSE on failure.
     */
    public static function imagescale($image, $new_width, $new_height = null, $mode = null) {}

    /**
     * Return an image containing the affine transformed src image, using an optional clipping area
     * @param \Pchp\Core\PhpResource $image An image resource, returned by one of the image creation functions, such as imagecreatetruecolor().
     * @param \Pchp\Core\PhpArray $affine Array with keys 0 to 5.
     * @param \Pchp\Core\PhpArray $clip Array with keys "x", "y", "width" and "height".
     * @return \Pchp\Core\PhpResource Return affined image resource on success or FALSE on failure.
     */
    public static function imageaffine($image, $affine, $clip = null) {}

    /**
     * Get an affine transformation matrix
     * @param int $type One of the IMG_AFFINE_* constants.
     * @param \Pchp\Core\PhpValue $options If type is IMG_AFFINE_TRANSLATE or IMG_AFFINE_SCALE, options has to be an array with keys x and y, both having float values. If type is IMG_AFFINE_ROTATE, IMG_AFFINE_SHEAR_HORIZONTAL or IMG_AFFINE_SHEAR_VERTICAL, options has to be a float specifying the angle.
     * @return \Pchp\Core\PhpArray Returns an affine transformation matrix.
     */
    public static function imageaffinematrixget($type, $options) {}

    /**
     * Concatenate two affine transformation matrices
     * @param \Pchp\Core\PhpArray $m1 An affine transformation matrix (an array with keys 0 to 5 and float values).
     * @param \Pchp\Core\PhpArray $m2 An affine transformation matrix (an array with keys 0 to 5 and float values).
     * @return \Pchp\Core\PhpArray An affine transformation matrix (an array with keys 0 to 5 and float values) or FALSE on failure.
     */
    public static function imageaffinematrixconcat($m1, $m2) {}

    /**
     * Allows to get the resolution of an image in DPI. The resolution is only used as meta information. It does not affect any drawing operations.
     * @param \Pchp\Core\PhpResource $image An image resource, returned by one of the image creation functions.
     * @return \Pchp\Core\PhpArray It returns an indexed array of the horizontal and vertical resolution on success, or FALSE on failure.
     */
    public static function imageresolution($image) {}

}
