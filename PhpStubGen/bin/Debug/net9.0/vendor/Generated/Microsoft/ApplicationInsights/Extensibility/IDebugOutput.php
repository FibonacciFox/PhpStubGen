<?php
declare(strict_types=1);

namespace Microsoft\ApplicationInsights\Extensibility;

/**
 * Stub generated from .NET type Microsoft.ApplicationInsights.Extensibility.IDebugOutput
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Encapsulates method call that has to be compiled with DEBUG compiler constant.
 */
interface IDebugOutput
{
    /**
     * Write the message to the VisualStudio output window.
     * @param string $message
     * @return void
     */
    public function WriteLine($message);

    /**
     * Checks to see if logging is enabled by an attached debugger.
     * @return bool true if a debugger is attached and logging is enabled; otherwise, false.
     */
    public function IsLogging();

    /**
     * Checks to see if debugger is attached.
     * @return bool true if debugger is attached.
     */
    public function IsAttached();

}
