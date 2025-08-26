<?php
declare(strict_types=1);

namespace System\Xml\Serialization;

/**
 * Stub generated from .NET type System.Xml.Serialization.IXmlSerializable
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IXmlSerializable
{
    /**
     * @return \System\Xml\Schema\XmlSchema
     */
    public function GetSchema();

    /**
     * @param \System\Xml\XmlReader $reader
     * @return void
     */
    public function ReadXml($reader);

    /**
     * @param \System\Xml\XmlWriter $writer
     * @return void
     */
    public function WriteXml($writer);

}
