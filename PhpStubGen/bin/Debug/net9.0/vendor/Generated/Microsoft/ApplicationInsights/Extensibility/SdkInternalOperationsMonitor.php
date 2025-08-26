<?php
declare(strict_types=1);

namespace Microsoft\ApplicationInsights\Extensibility;

/**
 * Stub generated from .NET type Microsoft.ApplicationInsights.Extensibility.SdkInternalOperationsMonitor
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Helps to define whether thread is performing SDK internal operation at the moment.
 */
abstract class SdkInternalOperationsMonitor
{
    /**
     * Determines whether the current thread executing the internal operation.
     * @return bool true if the current thread executing the internal operation; otherwise, false.
     */
    public static function IsEntered() {}

    /**
     * Marks the thread as executing the internal operation.
     * @return void
     */
    public static function Enter() {}

    /**
     * Unmarks the thread as executing the internal operation.
     * @return void
     */
    public static function Exit() {}

}
