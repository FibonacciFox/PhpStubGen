<?php
declare(strict_types=1);

namespace System\Configuration;

/**
 * Stub generated from .NET type System.Configuration.UriSection
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the Uri section within a configuration file.
 */
class UriSection extends \System\Configuration\ConfigurationSection
{
    /**
     * @var \System\Configuration\IdnElement
     * Gets an  object that contains the configuration setting for International Domain Name (IDN) processing in the  class.
     */
    public $Idn;

    /**
     * @var \System\Configuration\IriParsingElement
     * Gets an  object that contains the configuration setting for International Resource Identifiers (IRI) parsing in the  class.
     */
    public $IriParsing;

    /**
     * @var \System\Configuration\SchemeSettingElementCollection
     * Gets a  object that contains the configuration settings for scheme parsing in the  class.
     */
    public $SchemeSettings;

}
