<?php
declare(strict_types=1);

namespace Peachpie\Library\XmlDom;

/**
 * Stub generated from .NET type Peachpie.Library.XmlDom.DOMImplementation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides a number of methods for performing operations that are independent of any particular instance of the document object model.
 */
class DOMImplementation
{
    /**
     * Not implemented in PHP 7.1.1.
     * @param string $feature
     * @param string $version
     * @return \Peachpie\Library\XmlDom\DOMNode
     */
    public function getFeature($feature, $version) {}

    /**
     * Tests if this DOM implementation implements a specific feature.
     * @param string $feature The feature.
     * @param string $version The feature version.
     * @return bool True or false.
     */
    public function hasFeature($feature, $version) {}

    /**
     * Creates a new .
     * @param string $qualifiedName Name of the document type.
     * @param string $publicId The public identifier of the document type.
     * @param string $systemId The system identifier of the document type.
     * @return \Peachpie\Library\XmlDom\DOMDocumentType The .
     */
    public function createDocumentType($qualifiedName = null, $publicId = null, $systemId = null) {}

    /**
     * Creates a new .
     * @param string $namespaceUri The namespace URI of the root element to create.
     * @param string $qualifiedName The qualified name of the document element.
     * @param \Peachpie\Library\XmlDom\DOMDocumentType $docType The type of document to be created.
     * @return \Peachpie\Library\XmlDom\DOMDocument The .
     */
    public function createDocument($namespaceUri = null, $qualifiedName = null, $docType = null) {}

}
