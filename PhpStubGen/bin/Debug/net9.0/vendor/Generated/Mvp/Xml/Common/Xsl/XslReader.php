<?php
declare(strict_types=1);

namespace Mvp\Xml\Common\Xsl;

/**
 * Stub generated from .NET type Mvp.Xml.Common.Xsl.XslReader
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class XslReader extends \System\Xml\XmlReader
{
    /**
     * @var \System\Xml\Xsl\XslCompiledTransform
     */
    public $XslCompiledTransform;

    /**
     * @var int
     */
    public $InitialBufferSize;

    /**
     * @var int
     */
    public $AttributeCount;

    /**
     * @var string
     */
    public $BaseURI;

    /**
     * @var \System\Xml\XmlNameTable
     */
    public $NameTable;

    /**
     * @var int
     */
    public $Depth;

    /**
     * @var bool
     */
    public $EOF;

    /**
     * @var bool
     */
    public $HasValue;

    /**
     * @var \System\Xml\XmlNodeType
     */
    public $NodeType;

    /**
     * @var bool
     */
    public $IsEmptyElement;

    /**
     * @var string
     */
    public $LocalName;

    /**
     * @var string
     */
    public $NamespaceURI;

    /**
     * @var string
     */
    public $Prefix;

    /**
     * @var string
     */
    public $Value;

    /**
     * @var \System\Xml\ReadState
     */
    public $ReadState;

    /**
     * @var string
     */
    public $XmlLang;

    /**
     * @var \System\Xml\XmlSpace
     */
    public $XmlSpace;

    /**
     * @method string GetAttribute(string $name)
     * @method string GetAttribute(string $name, string $ns)
     * @method void MoveToAttribute(int $i)
     * @method bool MoveToAttribute(string $name, string $ns)
     */
    /**
     * @param \Mvp\Xml\Common\Xsl\XmlInput $input
     * @param \System\Xml\Xsl\XsltArgumentList $args
     * @return \System\Xml\XmlReader
     */
    public function StartTransform($input, $args) {}

    /**
     * @return bool
     */
    public function Read() {}

    /**
     * @return void
     */
    public function Close() {}

    /**
     * @param int $i
     * @return string
     */
    public function GetAttribute($i) {}

    /**
     * @param string $prefix
     * @return string
     */
    public function LookupNamespace($prefix) {}

    /**
     * @param string $name
     * @return bool
     */
    public function MoveToAttribute($name) {}

    /**
     * @return bool
     */
    public function MoveToElement() {}

    /**
     * @return bool
     */
    public function MoveToFirstAttribute() {}

    /**
     * @return bool
     */
    public function MoveToNextAttribute() {}

    /**
     * @return bool
     */
    public function ReadAttributeValue() {}

    /**
     * @return void
     */
    public function ResolveEntity() {}

}
