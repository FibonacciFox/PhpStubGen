<?php
declare(strict_types=1);

namespace System\Configuration;

/**
 * Stub generated from .NET type System.Configuration.ContextInformation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Encapsulates the context information that is associated with a  object. This class cannot be inherited.
 */
class ContextInformation
{
    /**
     * @var \System\Object
     * Gets the context of the environment where the configuration property is being evaluated.
     */
    public $HostingContext;

    /**
     * @var bool
     * Gets a value specifying whether the configuration property is being evaluated at the machine configuration level.
     */
    public $IsMachineLevel;

    /**
     * Provides an object containing configuration-section information based on the specified section name.
     * @param string $sectionName The name of the configuration section.
     * @return \System\Object An object containing the specified section within the configuration.
     */
    public function GetSection($sectionName) {}

}
