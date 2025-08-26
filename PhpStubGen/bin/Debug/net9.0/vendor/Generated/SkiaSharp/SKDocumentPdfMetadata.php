<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKDocumentPdfMetadata
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Optional metadata to be passed into the PDF factory function.
 */
class SKDocumentPdfMetadata extends \System\ValueType
{
    /**
     * @var string
     * The document's title.
     */
    public $Title;

    /**
     * @var string
     * The name of the person who created the document.
     */
    public $Author;

    /**
     * @var string
     * The subject of the document.
     */
    public $Subject;

    /**
     * @var string
     * Comma-separated keywords associated with the document.
     */
    public $Keywords;

    /**
     * @var string
     * The name of the product that created the original document, if the document was converted to PDF from another format.
     */
    public $Creator;

    /**
     * @var string
     * The product that is converting this document to PDF.
     */
    public $Producer;

    /**
     * @var float
     * Gets or sets the DPI (pixels-per-inch) at which features without native PDF support will be rasterized.
     */
    public $RasterDpi;

    /**
     * @var bool
     * Gets or sets a value indicating whether or not make the document PDF/A-2b conformant.
     */
    public $PdfA;

    /**
     * @var int
     * Gets or sets the encoding quality.
     */
    public $EncodingQuality;

    /**
     * @method bool Equals(\System\Object $obj)
     */
    /**
     * To be added.
     * @param \SkiaSharp\SKDocumentPdfMetadata $obj To be added.
     * @return bool To be added.
     */
    public function Equals($obj) {}

    /**
     * To be added.
     * @return int To be added.
     */
    public function GetHashCode() {}

}
