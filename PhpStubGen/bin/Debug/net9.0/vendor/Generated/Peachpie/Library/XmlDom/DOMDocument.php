<?php
declare(strict_types=1);

namespace Peachpie\Library\XmlDom;

/**
 * Stub generated from .NET type Peachpie.Library.XmlDom.DOMDocument
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an entire HTML or XML document; serves as the root of the document tree.
 */
class DOMDocument extends \Peachpie\Library\XmlDom\DOMNode
{
    /**
     * @var string
     * Returns "#document".
     */
    public $nodeName;

    /**
     * @var string
     * Returns null.
     */
    public $nodeValue;

    /**
     * @var int
     * Returns the type of the node ().
     */
    public $nodeType;

    /**
     * @var \Peachpie\Library\XmlDom\DOMDocumentType
     * Returns the node containing the DOCTYPE declaration.
     */
    public $doctype;

    /**
     * @var \Peachpie\Library\XmlDom\DOMImplementation
     * Returns the DOM implementation.
     */
    public $implementation;

    /**
     * @var \Peachpie\Library\XmlDom\DOMElement
     * Returns the root element of this document.
     */
    public $documentElement;

    /**
     * @var string
     * Returns the encoding of this document.
     */
    public $actualEncoding;

    /**
     * @var string
     * Returns the encoding of this document.
     */
    public $xmlEncoding;

    /**
     * @var string
     * Returns or set the encoding of this document.
     */
    public $encoding;

    /**
     * @var bool
     * Returns or sets the standalone flag of this document.
     */
    public $xmlStandalone;

    /**
     * @var bool
     * Returns or sets the standalone flag of this document.
     */
    public $standalone;

    /**
     * @var string
     * Returns or sets the XML version of this document.
     */
    public $xmlVersion;

    /**
     * @var string
     * Returns or sets the XML version of this document.
     */
    public $version;

    /**
     * @var bool
     * Returns true.
     */
    public $strictErrorChecking;

    /**
     * @var string
     * Returns the base URI of this document.
     */
    public $documentURI;

    /**
     * @var \Peachpie\Library\XmlDom\DOMConfiguration
     * Returns null.
     */
    public $config;

    /**
     * @var bool
     * Returns or sets whether XML is formatted by  and .
     */
    public $formatOutput;

    /**
     * @var bool
     * Returns of sets whether XML is validated against schema by  and .
     */
    public $validateOnParse;

    /**
     * @var bool
     * Returns false.
     */
    public $resolveExternals;

    /**
     * @var bool
     * Returns or sets whether whitespace should be preserved by this XML document.
     */
    public $preserveWhiteSpace;

    /**
     * @var bool
     * Returns false.
     */
    public $recover;

    /**
     * @var bool
     * Returns false.
     */
    public $substituteEntities;

    /**
     * @method bool load(\Pchp\Core\Context $ctx, string $filename, int $options)
     * @method bool loadHTML(\Pchp\Core\Context $ctx, string $source, int $options)
     */
    /**
     * @param string $version
     * @param string $encoding
     * @return void
     */
    public function __construct($version = null, $encoding = null) {}

    /**
     * Creates an element with the specified name and inner text.
     * @param string $name The qualified name of the element.
     * @param string $value The inner text (value) of the element.
     * @return \Peachpie\Library\XmlDom\DOMElement A new .
     */
    public function createElement($name, $value = null) {}

    /**
     * Creates a new document fragment.
     * @return \Peachpie\Library\XmlDom\DOMDocumentFragment A new .
     */
    public function createDocumentFragment() {}

    /**
     * Creates a new text node with the specified text.
     * @param string $data The text for the text node.
     * @return \Peachpie\Library\XmlDom\DOMText A new .
     */
    public function createTextNode($data) {}

    /**
     * Creates a comment node containing the specified data.
     * @param string $data The comment data.
     * @return \Peachpie\Library\XmlDom\DOMComment A new .
     */
    public function createComment($data) {}

    /**
     * Creates a CDATA section containing the specified data.
     * @param string $data The content of the new CDATA section.
     * @return \Peachpie\Library\XmlDom\DOMCdataSection A new .
     */
    public function createCDATASection($data) {}

    /**
     * Creates a processing instruction with the specified name and data.
     * @param string $target The name of the processing instruction.
     * @param string $data The data for the processing instruction.
     * @return \Peachpie\Library\XmlDom\DOMProcessingInstruction A new .
     */
    public function createProcessingInstruction($target, $data = null) {}

    /**
     * Creates an attribute with the specified name.
     * @param string $name The qualified name of the attribute.
     * @return \Peachpie\Library\XmlDom\DOMAttr A new .
     */
    public function createAttribute($name) {}

    /**
     * Creates an entity reference with the specified name.
     * @param string $name The name of the entity reference.
     * @return \Peachpie\Library\XmlDom\DOMEntityReference A new .
     */
    public function createEntityReference($name) {}

    /**
     * Creates an element with the specified namespace URI and qualified name.
     * @param string $namespaceURI The namespace URI of the element.
     * @param string $qualifiedName The qualified name of the element.
     * @param string $value The inner text (value) of the element.
     * @return \Peachpie\Library\XmlDom\DOMElement A new .
     */
    public function createElementNS($namespaceURI, $qualifiedName, $value = null) {}

    /**
     * Creates an attribute with the specified namespace URI and qualified name.
     * @param string $namespaceURI The namespace URI of the attribute.
     * @param string $qualifiedName The qualified name of the attribute.
     * @return \Peachpie\Library\XmlDom\DOMAttr A new .
     */
    public function createAttributeNS($namespaceURI, $qualifiedName) {}

    /**
     * Gets all descendant elements with the matching tag name.
     * @param string $name The tag name. Use * to return all elements within the element tree.
     * @return \Peachpie\Library\XmlDom\DOMNodeList A .
     */
    public function getElementsByTagName($name) {}

    /**
     * Gets all descendant elements with the matching namespace URI and local name.
     * @param string $namespaceUri The namespace URI.
     * @param string $localName The local name. Use * to return all elements within the element tree.
     * @return \Peachpie\Library\XmlDom\DOMNodeList A .
     */
    public function getElementsByTagNameNS($namespaceUri, $localName) {}

    /**
     * Gets the first element with the matching ID attribute.
     * @param string $elementId The attribute ID to match.
     * @return \Peachpie\Library\XmlDom\DOMElement A .
     */
    public function getElementById($elementId) {}

    /**
     * Imports a node from another document to the current document.
     * @param \Peachpie\Library\XmlDom\DOMNode $importedNode The node being imported.
     * @param bool $deep True to perform deep clone; otherwise false.
     * @return \Peachpie\Library\XmlDom\DOMNode The imported .
     */
    public function importNode($importedNode, $deep = null) {}

    /**
     * Not implemented in PHP 7.1.1.
     * @param \Peachpie\Library\XmlDom\DOMNode $source
     * @return \Peachpie\Library\XmlDom\DOMNode
     */
    public function adoptNode($source) {}

    /**
     * Puts the entire XML document into a "normal" form.
     * @return void
     */
    public function normalizeDocument() {}

    /**
     * Not implemented in PHP 7.1.1.
     * @param \Peachpie\Library\XmlDom\DOMNode $node
     * @param string $namespaceUri
     * @param string $qualifiedName
     * @return void
     */
    public function renameNode($node, $namespaceUri, $qualifiedName) {}

    /**
     * Register extended class used to create base node type.
     * @param string $baseclass The DOM class that you want to extend.
     * @param string $extendedclass Your extended class name. If NULL is provided, any previously registered class extending  will be removed.
     * @return bool Returns true on success or false on failure.
     */
    public function registerNodeClass($baseclass, $extendedclass) {}

    /**
     * To be used as a static method. Loads the XML document from the specified URL.
     * @param \Pchp\Core\Context $ctx
     * @param string $fileName
     * @return \Peachpie\Library\XmlDom\DOMDocument returns a  or FALSE on failure.
     */
    public static function load($ctx, $fileName) {}

    /**
     * Loads the XML document from the specified string.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $source The XML string.
     * @param int $options Undocumented.
     * @return bool True on success or false on failure.
     */
    public function loadXML($ctx, $source, $options = null) {}

    /**
     * Saves the XML document to the specified stream.
     * @param \Pchp\Core\Context $ctx Current runtime context.
     * @param string $filename The location of the file where the document should be saved.
     * @param int $options Unsupported.
     * @return \Pchp\Core\PhpValue The number of bytes written or false on error.
     */
    public function save($ctx, $filename, $options = null) {}

    /**
     * Returns the string representation of this document.
     * @param \Pchp\Core\Context $ctx Current runtime context.
     * @param \Peachpie\Library\XmlDom\DOMNode $node The node to dump (the entire document if null).
     * @param int $options Unsupported.
     * @return \Pchp\Core\PhpString The string representation of the document / the specified node or false.
     */
    public function saveXML($ctx, $node = null, $options = null) {}

    /**
     * To be used as a static method. Loads HTML from a string.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $source String containing HTML document.
     * @return \Peachpie\Library\XmlDom\DOMDocument returns a  or FALSE on failure.
     */
    public static function loadHTML($ctx, $source) {}

    /**
     * Loads HTML from a file.
     * @param \Pchp\Core\Context $ctx Current runtime context.
     * @param string $filename Path to a file containing HTML document.
     * @param int $options Unsupported.
     * @return bool
     */
    public function loadHTMLFile($ctx, $filename, $options = null) {}

    /**
     * Dumps the internal document into a string using HTML formatting.
     * @param \Pchp\Core\Context $ctx Current runtime context.
     * @param \Peachpie\Library\XmlDom\DOMNode $node Optional parameter to output a subset of the document.
     * @return \Pchp\Core\PhpString Returns the HTML, or FALSE if an error occurred.
     */
    public function saveHTML($ctx, $node = null) {}

    /**
     * Dumps the internal document into a file using HTML formatting.
     * @param \Pchp\Core\Context $ctx Current runtime context.
     * @param string $filename The path to the saved HTML document.
     * @return \Pchp\Core\PhpValue
     */
    public function saveHTMLFile($ctx, $filename) {}

    /**
     * Substitutes XIncludes in a DOMDocument Object
     * @param \Pchp\Core\Context $ctx
     * @param int $options
     * @return \Pchp\Core\PhpValue Returns the number of XIncludes in the document, -1 if some processing failed, or FALSE if there were no substitutions.
     */
    public function xinclude($ctx, $options = null) {}

    /**
     * Not implemented (System.Xml does not support post-load DTD validation).
     * @return bool
     */
    public function validate() {}

    /**
     * Validates the document against the specified XML schema.
     * @param \Pchp\Core\Context $ctx Current runtime context.
     * @param string $schemaFile URL for the file containing the XML schema to load.
     * @param int $flags Unsupported.
     * @return bool True or false.
     */
    public function schemaValidate($ctx, $schemaFile, $flags = null) {}

    /**
     * Validates the document against the specified XML schema.
     * @param \Pchp\Core\Context $ctx Current runtime context.
     * @param string $schemaString The XML schema string.
     * @param int $flags Unsupported.
     * @return bool True or false.
     */
    public function schemaValidateSource($ctx, $schemaString, $flags = null) {}

    /**
     * Not implemented (TODO: will need a Relax NG validator for this).
     * @param string $schemaFile
     * @return bool
     */
    public function relaxNGValidate($schemaFile) {}

    /**
     * Not implemented (TODO: will need a Relax NG validator for this).
     * @param string $schema
     * @return bool
     */
    public function relaxNGValidateSource($schema) {}

}
