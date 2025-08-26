<?php
declare(strict_types=1);

namespace Peachpie\Library\Graphics;

/**
 * Stub generated from .NET type Peachpie.Library.Graphics.Exif
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Implements PHP functions provided by EXIF extension.
 */
abstract class Exif
{
    /**
     * This is alternative alias of .
     * @param \Pchp\Core\Context $ctx
     * @param string $filename
     * @param string $sections_needed
     * @param bool $sub_arrays
     * @param bool $read_thumbnail
     * @return \Pchp\Core\PhpArray
     */
    public static function read_exif_data($ctx, $filename, $sections_needed = null, $sub_arrays = null, $read_thumbnail = null) {}

    /**
     * Reads the EXIF headers from JPEG or TIFF
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $filename The name of the image file being read. This cannot be an URL.
     * @param string $sections_needed Is a comma separated list of sections that need to be present in file to produce a result array. If none of the requested sections could be found the return value is FALSE.  FILE: FileName, FileSize, FileDateTime, SectionsFound COMPUTED: html, Width, Height, IsColor, and more if available. Height and Width are computed the same way getimagesize() does so their values must not be part of any header returned. Also, html is a height/width text string to be used inside normal HTML. ANY_TAG: Any information that has a Tag e.g. IFD0, EXIF, ... IFD0: All tagged data of IFD0. In normal imagefiles this contains image size and so forth. THUMBNAIL: A file is supposed to contain a thumbnail if it has a second IFD. All tagged information about the embedded thumbnail is stored in this section. COMMENT: Comment headers of JPEG images. EXIF: The EXIF section is a sub section of IFD0. It contains more detailed information about an image. Most of these entries are digital camera related.
     * @param bool $sub_arrays Specifies whether or not each section becomes an array. The sections COMPUTED, THUMBNAIL, and COMMENT always become arrays as they may contain values whose names conflict with other sections.
     * @param bool $read_thumbnail When set to TRUE the thumbnail itself is read. Otherwise, only the tagged data is read.
     * @return \Pchp\Core\PhpArray It returns an associative array where the array indexes are the header names and the array values are the values associated with those headers. If no data can be returned, FALSE is returned.
     */
    public static function exif_read_data($ctx, $filename, $sections_needed = null, $sub_arrays = null, $read_thumbnail = null) {}

    /**
     * Get the header name for an index
     * @param int $index
     * @return string
     */
    public static function exif_tagname($index) {}

    /**
     * Determine the type of an image
     * @param \Pchp\Core\Context $ctx
     * @param string $imagefile
     * @return int
     */
    public static function exif_imagetype($ctx, $imagefile) {}

    /**
     * Retrieve the embedded thumbnail of a TIFF or JPEG image
     * @param \Pchp\Core\Context $ctx
     * @param string $filename
     * @param \Pchp\Core\PhpAlias $width
     * @param \Pchp\Core\PhpAlias $height
     * @param \Pchp\Core\PhpAlias $imagetype
     * @return \Pchp\Core\PhpString
     */
    public static function exif_thumbnail($ctx, $filename, $width = null, $height = null, $imagetype = null) {}

}
