<?php
declare(strict_types=1);

namespace System\Configuration\Internal;

/**
 * Stub generated from .NET type System.Configuration.Internal.IInternalConfigConfigurationFactory
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines the interfaces used by the internal design time API to create a  object.
 */
interface IInternalConfigConfigurationFactory
{
    /**
     * Creates and initializes a  object.
     * @param \System\Type $typeConfigHost The  of the  object to be created.
     * @param array $hostInitConfigurationParams A parameter array of  that contains the parameters to be applied to the created  object.
     * @return \System\Configuration\Configuration A  object.
     */
    public function Create($typeConfigHost, $hostInitConfigurationParams);

    /**
     * Normalizes a location subpath of a path to a configuration file.
     * @param string $subPath A string representing the path to the configuration file.
     * @param \System\Configuration\Internal\IConfigErrorInfo $errorInfo An instance of  or .
     * @return string A normalized subpath string.
     */
    public function NormalizeLocationSubPath($subPath, $errorInfo);

}
