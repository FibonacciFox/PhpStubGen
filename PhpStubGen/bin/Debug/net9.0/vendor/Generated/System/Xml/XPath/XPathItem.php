<?php
declare(strict_types=1);

namespace System\Xml\XPath;

/**
 * Stub generated from .NET type System.Xml.XPath.XPathItem
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class XPathItem
{
    /**
     * @var bool
     */
    public $IsNode;

    /**
     * @var \System\Xml\Schema\XmlSchemaType
     */
    public $XmlType;

    /**
     * @var string
     */
    public $Value;

    /**
     * @var \System\Object
     */
    public $TypedValue;

    /**
     * @var \System\Type
     */
    public $ValueType;

    /**
     * @var bool
     */
    public $ValueAsBoolean;

    /**
     * @var \System\DateTime
     */
    public $ValueAsDateTime;

    /**
     * @var float
     */
    public $ValueAsDouble;

    /**
     * @var int
     */
    public $ValueAsInt;

    /**
     * @var int
     */
    public $ValueAsLong;

    /**
     * @method \System\Object ValueAs(\System\Type $returnType, \System\Xml\IXmlNamespaceResolver $nsResolver)
     */
    /**
     * @param \System\Type $returnType
     * @return \System\Object
     */
    public function ValueAs($returnType) {}

}
