<?php
declare(strict_types=1);

namespace System\Configuration\Internal;

/**
 * Stub generated from .NET type System.Configuration.Internal.IConfigSystem
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines an interface used by .NET to support the initialization of configuration properties.
 */
interface IConfigSystem
{
    /**
     * @property \System\Configuration\Internal\IInternalConfigHost $Host Gets the configuration host.
     * @property \System\Configuration\Internal\IInternalConfigRoot $Root Gets the root of the configuration hierarchy.
     */
    /**
     * Initializes a configuration object.
     * @param \System\Type $typeConfigHost The type of configuration host.
     * @param array $hostInitParams An array of configuration host parameters.
     * @return void
     */
    public function Init($typeConfigHost, $hostInitParams);

}
