<?php
declare(strict_types=1);

namespace Peachpie\Library\Graphics;

/**
 * Stub generated from .NET type Peachpie.Library.Graphics.PhpImage
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class PhpImage
{
    /**
     * Get the size of an image.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $filename This parameter specifies the file you wish to retrieve information about. It can reference a local file or (configuration permitting) a remote file using one of the supported streams.
     * @param \Pchp\Core\PhpAlias $imageinfo This optional parameter allows you to extract some extended information from the image file.
     * @return \Pchp\Core\PhpArray
     */
    public static function getimagesize($ctx, $filename, $imageinfo = null) {}

    /**
     * Get the size of an image.
     * @param array $bytes Content of the image.
     * @param \Pchp\Core\PhpAlias $imageinfo This optional parameter allows you to extract some extended information from the image file.
     * @return \Pchp\Core\PhpArray
     */
    public static function getimagesizefromstring($bytes, $imageinfo = null) {}

    /**
     * Parse a binary IPTC block into single tags.
     * @param array $iptcblock A binary IPTC block.
     * @return \Pchp\Core\PhpArray Returns an array using the tagmarker as an index and the value as the value. It returns FALSE on error or if no IPTC data was found.
     */
    public static function iptcparse($iptcblock) {}

    /**
     * Embeds binary IPTC data into a JPEG image.
     * @param array $iptcdata The data to be written.
     * @param string $jpeg_file_name Path to the JPEG image.
     * @param int $spool Spool flag. If the spool flag is over 2 then the JPEG will be returned as a string.
     * @return \Pchp\Core\PhpValue If success and spool flag is lower than 2 then the JPEG will not be returned as a string, FALSE on errors.
     */
    public static function iptcembed($iptcdata, $jpeg_file_name, $spool = null) {}

    /**
     * Get file extension for image type
     * @param \Peachpie\Library\Graphics\PhpImage\ImageType $imagetype
     * @param bool $include_dot
     * @return string
     */
    public static function image_type_to_extension($imagetype, $include_dot = null) {}

    /**
     * Get Mime-Type for image-type returned by getimagesize, exif_read_data, exif_thumbnail, exif_imagetype
     * @param \Peachpie\Library\Graphics\PhpImage\ImageType $imagetype
     * @return string
     */
    public static function image_type_to_mime_type($imagetype) {}

}
