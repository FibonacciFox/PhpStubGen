<?php
declare(strict_types=1);

namespace System\Configuration;

/**
 * Stub generated from .NET type System.Configuration.IgnoreSectionHandler
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides a legacy section-handler definition for configuration sections that are not handled by the  types.
 */
class IgnoreSectionHandler implements \System\Configuration\IConfigurationSectionHandler
{
    /**
     * Creates a new configuration handler and adds the specified configuration object to the section-handler collection.
     * @param \System\Object $parent The configuration settings in a corresponding parent configuration section.
     * @param \System\Object $configContext The virtual path for which the configuration section handler computes configuration values. Normally this parameter is reserved and is .
     * @param \System\Xml\XmlNode $section An  that contains the configuration information to be handled. Provides direct access to the XML contents of the configuration section.
     * @return \System\Object The created configuration handler object.
     */
    public function Create($parent, $configContext, $section) {}

}
