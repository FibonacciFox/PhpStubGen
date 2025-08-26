<?php
declare(strict_types=1);

namespace Mvp\Xml\Common;

/**
 * Stub generated from .NET type Mvp.Xml.Common.XmlFragmentReader
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class XmlFragmentReader extends \Mvp\Xml\Common\XmlWrappingReader
{
    /**
     * @var \System\Xml\ReadState
     */
    public $ReadState;

    /**
     * @var \System\Xml\XmlNodeType
     */
    public $NodeType;

    /**
     * @var int
     */
    public $Depth;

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
    public $Name;

    /**
     * @return bool
     */
    public function Read() {}

}
