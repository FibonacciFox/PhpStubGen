<?php
declare(strict_types=1);

namespace HtmlAgilityPack;

/**
 * Stub generated from .NET type HtmlAgilityPack.MixedCodeDocument
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a document with mixed code and text. ASP, ASPX, JSP, are good example of such documents.
 */
class MixedCodeDocument
{
    /**
     * @var string
     * Gets the code represented by the mixed code document seen as a template.
     */
    public $Code;

    /**
     * @var \HtmlAgilityPack\MixedCodeDocumentFragmentList
     * Gets the list of code fragments in the document.
     */
    public $CodeFragments;

    /**
     * @var \HtmlAgilityPack\MixedCodeDocumentFragmentList
     * Gets the list of all fragments in the document.
     */
    public $Fragments;

    /**
     * @var \System\Text\Encoding
     * Gets the encoding of the stream used to read the document.
     */
    public $StreamEncoding;

    /**
     * @var \HtmlAgilityPack\MixedCodeDocumentFragmentList
     * Gets the list of text fragments in the document.
     */
    public $TextFragments;

    /**
     * @method void Load(\System\IO\Stream $stream, bool $detectEncodingFromByteOrderMarks)
     * @method void Load(\System\IO\Stream $stream, \System\Text\Encoding $encoding)
     * @method void Load(\System\IO\Stream $stream, \System\Text\Encoding $encoding, bool $detectEncodingFromByteOrderMarks)
     * @method void Load(\System\IO\Stream $stream, \System\Text\Encoding $encoding, bool $detectEncodingFromByteOrderMarks, int $buffersize)
     * @method void Load(string $path)
     * @method void Load(string $path, bool $detectEncodingFromByteOrderMarks)
     * @method void Load(string $path, \System\Text\Encoding $encoding)
     * @method void Load(string $path, \System\Text\Encoding $encoding, bool $detectEncodingFromByteOrderMarks)
     * @method void Load(string $path, \System\Text\Encoding $encoding, bool $detectEncodingFromByteOrderMarks, int $buffersize)
     * @method void Load(\System\IO\TextReader $reader)
     * @method void Save(\System\IO\Stream $outStream, \System\Text\Encoding $encoding)
     * @method void Save(string $filename)
     * @method void Save(string $filename, \System\Text\Encoding $encoding)
     * @method void Save(\System\IO\StreamWriter $writer)
     * @method void Save(\System\IO\TextWriter $writer)
     */
    /**
     * Create a code fragment instances.
     * @return \HtmlAgilityPack\MixedCodeDocumentCodeFragment The newly created code fragment instance.
     */
    public function CreateCodeFragment() {}

    /**
     * Create a text fragment instances.
     * @return \HtmlAgilityPack\MixedCodeDocumentTextFragment The newly created text fragment instance.
     */
    public function CreateTextFragment() {}

    /**
     * Loads a mixed code document from a stream.
     * @param \System\IO\Stream $stream The input stream.
     * @return void
     */
    public function Load($stream) {}

    /**
     * Loads a mixed document from a text
     * @param string $html The text to load.
     * @return void
     */
    public function LoadHtml($html) {}

    /**
     * Saves the mixed document to the specified stream.
     * @param \System\IO\Stream $outStream The stream to which you want to save.
     * @return void
     */
    public function Save($outStream) {}

}
