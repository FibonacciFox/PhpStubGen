<?php
declare(strict_types=1);

namespace System\Xml;

/**
 * Stub generated from .NET type System.Xml.XmlException
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class XmlException extends \System\SystemException
{
    /**
     * @var int
     */
    public $LineNumber;

    /**
     * @var int
     */
    public $LinePosition;

    /**
     * @var string
     */
    public $SourceUri;

    /**
     * @var string
     */
    public $Message;

    /**
     * @param \System\Runtime\Serialization\SerializationInfo $info
     * @param \System\Runtime\Serialization\StreamingContext $context
     * @return void
     */
    public function GetObjectData($info, $context) {}

}
