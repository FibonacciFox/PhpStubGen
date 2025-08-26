<?php
declare(strict_types=1);

namespace HtmlAgilityPack;

/**
 * Stub generated from .NET type HtmlAgilityPack.HtmlDocument
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a complete HTML document.
 */
class HtmlDocument implements \System\Xml\XPath\IXPathNavigable
{
    /**
     * @var bool
     * True to disable, false to enable the behavior tag p.
     */
    public static $DisableBehaviorTagP;

    /**
     * @var string
     * Gets the parsed text.
     */
    public $ParsedText;

    /**
     * @var int
     * Defines the max level we would go deep into the html document. If this depth level is exceeded, and exception is thrown.
     */
    public static $MaxDepthLevel;

    /**
     * @var int
     * Gets the document CRC32 checksum if OptionComputeChecksum was set to true before parsing, 0 otherwise.
     */
    public $CheckSum;

    /**
     * @var \System\Text\Encoding
     * Gets the document's declared encoding. Declared encoding is determined using the meta http-equiv="content-type" content="text/html;charset=XXXXX" html node (pre-HTML5) or the meta charset="XXXXX" html node (HTML5).
     */
    public $DeclaredEncoding;

    /**
     * @var \HtmlAgilityPack\HtmlNode
     * Gets the root node of the document.
     */
    public $DocumentNode;

    /**
     * @var \System\Text\Encoding
     * Gets the document's output encoding.
     */
    public $Encoding;

    /**
     * @var string
     * Gets the remaining text. Will always be null if OptionStopperNodeName is null.
     */
    public $Remainder;

    /**
     * @var int
     * Gets the offset of Remainder in the original Html text. If OptionStopperNodeName is null, this will return the length of the original Html text.
     */
    public $RemainderOffset;

    /**
     * @var \System\Text\Encoding
     * Gets the document's stream encoding.
     */
    public $StreamEncoding;

    /**
     * @method string GetXmlName(string $name, bool $isAttribute, bool $preserveXmlNamespaces)
     * @method \HtmlAgilityPack\HtmlAttribute CreateAttribute(string $name, string $value)
     * @method \HtmlAgilityPack\HtmlCommentNode CreateComment(string $comment)
     * @method \HtmlAgilityPack\HtmlTextNode CreateTextNode(string $text)
     * @method \System\Text\Encoding DetectEncoding(\System\IO\Stream $stream, bool $checkHtml)
     * @method \System\Text\Encoding DetectEncoding(\System\IO\TextReader $reader)
     * @method \System\Text\Encoding DetectEncoding(string $path)
     * @method void Load(\System\IO\Stream $stream, bool $detectEncodingFromByteOrderMarks)
     * @method void Load(\System\IO\Stream $stream, \System\Text\Encoding $encoding)
     * @method void Load(\System\IO\Stream $stream, \System\Text\Encoding $encoding, bool $detectEncodingFromByteOrderMarks)
     * @method void Load(\System\IO\Stream $stream, \System\Text\Encoding $encoding, bool $detectEncodingFromByteOrderMarks, int $buffersize)
     * @method void Load(\System\IO\TextReader $reader)
     * @method void Load(string $path)
     * @method void Load(string $path, bool $detectEncodingFromByteOrderMarks)
     * @method void Load(string $path, \System\Text\Encoding $encoding)
     * @method void Load(string $path, \System\Text\Encoding $encoding, bool $detectEncodingFromByteOrderMarks)
     * @method void Load(string $path, \System\Text\Encoding $encoding, bool $detectEncodingFromByteOrderMarks, int $buffersize)
     * @method void Save(\System\IO\Stream $outStream, \System\Text\Encoding $encoding)
     * @method void Save(\System\IO\StreamWriter $writer)
     * @method void Save(\System\IO\TextWriter $writer)
     * @method void Save(\System\Xml\XmlWriter $writer)
     * @method void Save(string $filename)
     * @method void Save(string $filename, \System\Text\Encoding $encoding)
     * @method void DetectEncodingAndLoad(string $path, bool $detectEncoding)
     */
    /**
     * Gets a valid XML name.
     * @param string $name Any text.
     * @return string A string that is a valid XML name.
     */
    public static function GetXmlName($name) {}

    /**
     * @param string $tagName
     * @return void
     */
    public function UseAttributeOriginalName($tagName) {}

    /**
     * Applies HTML encoding to a specified string.
     * @param string $html The input string to encode. May not be null.
     * @return string The encoded string.
     */
    public static function HtmlEncode($html) {}

    /**
     * Determines if the specified character is considered as a whitespace character.
     * @param int $c The character to check.
     * @return bool true if if the specified character is considered as a whitespace character.
     */
    public static function IsWhiteSpace($c) {}

    /**
     * Creates an HTML attribute with the specified name.
     * @param string $name The name of the attribute. May not be null.
     * @return \HtmlAgilityPack\HtmlAttribute The new HTML attribute.
     */
    public function CreateAttribute($name) {}

    /**
     * Creates an HTML comment node.
     * @return \HtmlAgilityPack\HtmlCommentNode The new HTML comment node.
     */
    public function CreateComment() {}

    /**
     * Creates an HTML element node with the specified name.
     * @param string $name The qualified name of the element. May not be null.
     * @return \HtmlAgilityPack\HtmlNode The new HTML node.
     */
    public function CreateElement($name) {}

    /**
     * Creates an HTML text node.
     * @return \HtmlAgilityPack\HtmlTextNode The new HTML text node.
     */
    public function CreateTextNode() {}

    /**
     * Detects the encoding of an HTML stream.
     * @param \System\IO\Stream $stream The input stream. May not be null.
     * @return \System\Text\Encoding The detected encoding.
     */
    public function DetectEncoding($stream) {}

    /**
     * Detects the encoding of an HTML text.
     * @param string $html The input html text. May not be null.
     * @return \System\Text\Encoding The detected encoding.
     */
    public function DetectEncodingHtml($html) {}

    /**
     * Gets the HTML node with the specified 'id' attribute value.
     * @param string $id The attribute id to match. May not be null.
     * @return \HtmlAgilityPack\HtmlNode The HTML node with the matching id or null if not found.
     */
    public function GetElementbyId($id) {}

    /**
     * Loads an HTML document from a stream.
     * @param \System\IO\Stream $stream The input stream.
     * @return void
     */
    public function Load($stream) {}

    /**
     * Loads the HTML document from the specified string.
     * @param string $html String containing the HTML document to load. May not be null.
     * @return void
     */
    public function LoadHtml($html) {}

    /**
     * Saves the HTML document to the specified stream.
     * @param \System\IO\Stream $outStream The stream to which you want to save.
     * @return void
     */
    public function Save($outStream) {}

    /**
     * Detects the encoding of an HTML document from a file first, and then loads the file.
     * @param string $path The complete file path to be read.
     * @return void
     */
    public function DetectEncodingAndLoad($path) {}

    /**
     * Creates a new XPathNavigator object for navigating this HTML document.
     * @return \System\Xml\XPath\XPathNavigator An XPathNavigator object. The XPathNavigator is positioned on the root of the document.
     */
    public function CreateNavigator() {}

}
