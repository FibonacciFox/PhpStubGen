<?php
declare(strict_types=1);

namespace System\Configuration;

/**
 * Stub generated from .NET type System.Configuration.IConfigurationSectionHandler
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Handles the access to certain configuration sections.
 */
interface IConfigurationSectionHandler
{
    /**
     * Creates a configuration section handler.
     * @param \System\Object $parent Parent object.
     * @param \System\Object $configContext Configuration context object.
     * @param \System\Xml\XmlNode $section Section XML node.
     * @return \System\Object The created section handler object.
     */
    public function Create($parent, $configContext, $section);

}
