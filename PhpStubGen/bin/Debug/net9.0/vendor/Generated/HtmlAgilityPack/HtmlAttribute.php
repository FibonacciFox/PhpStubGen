<?php
declare(strict_types=1);

namespace HtmlAgilityPack;

/**
 * Stub generated from .NET type HtmlAgilityPack.HtmlAttribute
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an HTML attribute.
 */
class HtmlAttribute implements \System\IComparable
{
    /**
     * @var int
     * Gets the line number of this attribute in the document.
     */
    public $Line;

    /**
     * @var int
     * Gets the column number of this attribute in the document.
     */
    public $LinePosition;

    /**
     * @var int
     * Gets the stream position of the value of this attribute in the document, relative to the start of the document.
     */
    public $ValueStartIndex;

    /**
     * @var int
     * Gets the length of the value.
     */
    public $ValueLength;

    /**
     * @var bool
     * Gets or sets a value indicating whether the attribute should use the original name.
     */
    public $UseOriginalName;

    /**
     * @var string
     * Gets the qualified name of the attribute.
     */
    public $Name;

    /**
     * @var string
     * Name of attribute with original case
     */
    public $OriginalName;

    /**
     * @var \HtmlAgilityPack\HtmlDocument
     * Gets the HTML document to which this attribute belongs.
     */
    public $OwnerDocument;

    /**
     * @var \HtmlAgilityPack\HtmlNode
     * Gets the HTML node to which this attribute belongs.
     */
    public $OwnerNode;

    /**
     * @var \HtmlAgilityPack\AttributeValueQuote
     * Specifies what type of quote the data should be wrapped in
     */
    public $QuoteType;

    /**
     * @var int
     * Gets the stream position of this attribute in the document, relative to the start of the document.
     */
    public $StreamPosition;

    /**
     * @var string
     * Gets or sets the value of the attribute.
     */
    public $Value;

    /**
     * @var string
     * Gets the DeEntitized value of the attribute.
     */
    public $DeEntitizeValue;

    /**
     * @var string
     * Gets a valid XPath string that points to this Attribute
     */
    public $XPath;

    /**
     * Compares the current instance with another attribute. Comparison is based on attributes' name.
     * @param \System\Object $obj An attribute to compare with this instance.
     * @return int A 32-bit signed integer that indicates the relative order of the names comparison.
     */
    public function CompareTo($obj) {}

    /**
     * Creates a duplicate of this attribute.
     * @return \HtmlAgilityPack\HtmlAttribute The cloned attribute.
     */
    public function Clone() {}

    /**
     * Removes this attribute from it's parents collection
     * @return void
     */
    public function Remove() {}

}
