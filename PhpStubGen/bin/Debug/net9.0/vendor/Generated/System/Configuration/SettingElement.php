<?php
declare(strict_types=1);

namespace System\Configuration;

/**
 * Stub generated from .NET type System.Configuration.SettingElement
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a simplified configuration element used for updating elements in the configuration. This class cannot be inherited.
 */
class SettingElement extends \System\Configuration\ConfigurationElement
{
    /**
     * @var string
     * Gets or sets the name of the  object.
     */
    public $Name;

    /**
     * @var \System\Configuration\SettingsSerializeAs
     * Gets or sets the serialization mechanism used to persist the values of the  object.
     */
    public $SerializeAs;

    /**
     * @var \System\Configuration\SettingValueElement
     * Gets or sets the value of a  object by using a  object.
     */
    public $Value;

    /**
     * Compares the current  instance to the specified object.
     * @param \System\Object $settings The object to compare with.
     * @return bool if the  instance is equal to the specified object; otherwise, .
     */
    public function Equals($settings) {}

    /**
     * Gets a unique value representing the  current instance.
     * @return int A unique value representing the  current instance.
     */
    public function GetHashCode() {}

}
