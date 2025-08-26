<?php
declare(strict_types=1);

namespace System\Configuration;

/**
 * Stub generated from .NET type System.Configuration.SettingValueElement
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Contains the XML representing the serialized value of the setting. This class cannot be inherited.
 */
class SettingValueElement extends \System\Configuration\ConfigurationElement
{
    /**
     * @var \System\Xml\XmlNode
     * Gets or sets the value of a  object by using an  object.
     */
    public $ValueXml;

    /**
     * Compares the current  instance to the specified object.
     * @param \System\Object $settingValue The object to compare.
     * @return bool if the  instance is equal to the specified object; otherwise, .
     */
    public function Equals($settingValue) {}

    /**
     * Gets a unique value representing the  current instance.
     * @return int A unique value representing the  current instance.
     */
    public function GetHashCode() {}

}
