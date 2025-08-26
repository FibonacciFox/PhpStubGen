<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKDocument
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A high-level API for creating a document-based canvas.
 */
class SKDocument extends \SkiaSharp\SKObject implements \SkiaSharp\ISKReferenceCounted, \SkiaSharp\ISKSkipObjectRegistration
{
    /**
     * @method \SkiaSharp\SKCanvas BeginPage(float $width, float $height, \SkiaSharp\SKRect $content)
     * @method \SkiaSharp\SKDocument CreateXps(\System\IO\Stream $stream)
     * @method \SkiaSharp\SKDocument CreateXps(\SkiaSharp\SKWStream $stream)
     * @method \SkiaSharp\SKDocument CreateXps(string $path, float $dpi)
     * @method \SkiaSharp\SKDocument CreateXps(\System\IO\Stream $stream, float $dpi)
     * @method \SkiaSharp\SKDocument CreateXps(\SkiaSharp\SKWStream $stream, float $dpi)
     * @method \SkiaSharp\SKDocument CreatePdf(\SkiaSharp\SKWStream $stream, \SkiaSharp\SKDocumentPdfMetadata $metadata, float $dpi)
     * @method \SkiaSharp\SKDocument CreatePdf(\System\IO\Stream $stream)
     * @method \SkiaSharp\SKDocument CreatePdf(\SkiaSharp\SKWStream $stream)
     * @method \SkiaSharp\SKDocument CreatePdf(string $path, float $dpi)
     * @method \SkiaSharp\SKDocument CreatePdf(\System\IO\Stream $stream, float $dpi)
     * @method \SkiaSharp\SKDocument CreatePdf(\SkiaSharp\SKWStream $stream, float $dpi)
     * @method \SkiaSharp\SKDocument CreatePdf(string $path, \SkiaSharp\SKDocumentPdfMetadata $metadata)
     * @method \SkiaSharp\SKDocument CreatePdf(\System\IO\Stream $stream, \SkiaSharp\SKDocumentPdfMetadata $metadata)
     * @method \SkiaSharp\SKDocument CreatePdf(\SkiaSharp\SKWStream $stream, \SkiaSharp\SKDocumentPdfMetadata $metadata)
     */
    /**
     * Stops producing the document immediately.
     * @return void
     */
    public function Abort() {}

    /**
     * Begins a new page for the document, returning the canvas that will draw into the page.
     * @param float $width The width of the page.
     * @param float $height The height of the page.
     * @return \SkiaSharp\SKCanvas Returns a canvas for the new page.
     */
    public function BeginPage($width, $height) {}

    /**
     * Completes the drawing for the current page created by .
     * @return void
     */
    public function EndPage() {}

    /**
     * Closes the current file or stream holding the document's contents.
     * @return void
     */
    public function Close() {}

    /**
     * Create a XPS-backed document, writing the results into a file.
     * @param string $path The path of the file to write to.
     * @return \SkiaSharp\SKDocument Returns the new XPS-backed document.
     */
    public static function CreateXps($path) {}

    /**
     * Create a PDF-backed document, writing the results into a file.
     * @param string $path The path of the file to write to.
     * @return \SkiaSharp\SKDocument Returns the new PDF-backed document.
     */
    public static function CreatePdf($path) {}

    /**
     * @return \System\IntPtr
     */
    public function get_Handle() {}

}
