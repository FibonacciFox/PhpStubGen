<?php
declare(strict_types=1);

namespace System\Configuration\Internal;

/**
 * Stub generated from .NET type System.Configuration.Internal.IInternalConfigSettingsFactory
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines an interface used by the configuration system to set the  class.
 */
interface IInternalConfigSettingsFactory
{
    /**
     * Provides hierarchical configuration settings and extensions specific to ASP.NET to the configuration system.
     * @param \System\Configuration\Internal\IInternalConfigSystem $internalConfigSystem An  object used by the  class.
     * @param bool $initComplete if the initialization process of the configuration system is complete; otherwise, .
     * @return void
     */
    public function SetConfigurationSystem($internalConfigSystem, $initComplete);

    /**
     * Indicates that initialization of the configuration system has completed.
     * @return void
     */
    public function CompleteInit();

}
