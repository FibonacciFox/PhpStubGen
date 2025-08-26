<?php
declare(strict_types=1);

namespace System\Configuration;

/**
 * Stub generated from .NET type System.Configuration.ConfigurationErrorsException
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The exception that is thrown when a configuration error has occurred.
 */
class ConfigurationErrorsException extends \System\Configuration\ConfigurationException
{
    /**
     * @var string
     * Gets an extended description of why this configuration exception was thrown.
     */
    public $Message;

    /**
     * @var string
     * Gets the path to the configuration file that caused this configuration exception to be thrown.
     */
    public $Filename;

    /**
     * @var int
     * Gets the line number within the configuration file at which this configuration exception was thrown.
     */
    public $Line;

    /**
     * @var \System\Collections\ICollection
     * Gets a collection of errors that detail the reasons this  exception was thrown.
     */
    public $Errors;

    /**
     * @method int GetLineNumber(\System\Xml\XmlReader $reader)
     * @method string GetFilename(\System\Xml\XmlReader $reader)
     */
    /**
     * Sets the  object with the file name and line number at which this configuration exception occurred.
     * @param \System\Runtime\Serialization\SerializationInfo $info The object that holds the information to be serialized.
     * @param \System\Runtime\Serialization\StreamingContext $context The contextual information about the source or destination.
     * @return void
     */
    public function GetObjectData($info, $context) {}

    /**
     * Gets the line number within the configuration file that the internal  object represented when this configuration exception was thrown.
     * @param \System\Xml\XmlNode $node The  object that caused this  exception to be thrown.
     * @return int The line number within the configuration file that contains the  object being parsed when this configuration exception was thrown.
     */
    public static function GetLineNumber($node) {}

    /**
     * Gets the path to the configuration file from which the internal  object was loaded when this configuration exception was thrown.
     * @param \System\Xml\XmlNode $node The  object that caused this  exception to be thrown.
     * @return string The path to the configuration file from which the internal  object was loaded when this configuration exception was thrown.
     */
    public static function GetFilename($node) {}

}
