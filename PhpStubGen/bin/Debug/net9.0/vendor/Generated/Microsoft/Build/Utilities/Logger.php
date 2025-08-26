<?php
declare(strict_types=1);

namespace Microsoft\Build\Utilities;

/**
 * Stub generated from .NET type Microsoft.Build.Utilities.Logger
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * This helper base class provides default functionality for loggers that handle events raised by the build engine. This class can only be instantiated in a derived form.
 */
abstract class Logger implements \Microsoft\Build\Framework\ILogger
{
    /**
     * @var \Microsoft\Build\Framework\LoggerVerbosity
     * Gets or sets the level of detail to show in the event log.
     */
    public $Verbosity;

    /**
     * @var string
     * Gets or sets the user-specified parameters to the logger. Derived class can ignore if it doesn't take parameters.
     */
    public $Parameters;

    /**
     * Must be implemented by derived class to subscribe to build events.
     * @param \Microsoft\Build\Framework\IEventSource $eventSource The available events that a logger can subscribe to.
     * @return void
     */
    public function Initialize($eventSource) {}

    /**
     * Derived class should override if it needs to release any resources.
     * @return void
     */
    public function Shutdown() {}

    /**
     * Generates a message in the default format from a BuildErrorEventArgs object.
     * @param \Microsoft\Build\Framework\BuildErrorEventArgs $args Error event arguments
     * @return string Error message in canonical format
     */
    public function FormatErrorEvent($args) {}

    /**
     * Generates a message in the default format from a BuildWarningEventArgs object.
     * @param \Microsoft\Build\Framework\BuildWarningEventArgs $args Warning event arguments
     * @return string Warning message in canonical format
     */
    public function FormatWarningEvent($args) {}

    /**
     * Determines whether the current verbosity setting is at least the value passed in.
     * @param \Microsoft\Build\Framework\LoggerVerbosity $checkVerbosity
     * @return bool
     */
    public function IsVerbosityAtLeast($checkVerbosity) {}

    /**
     * @return \Microsoft\Build\Framework\LoggerVerbosity
     */
    public function get_Verbosity() {}

    /**
     * @param \Microsoft\Build\Framework\LoggerVerbosity $value
     * @return void
     */
    public function set_Verbosity($value) {}

    /**
     * @return string
     */
    public function get_Parameters() {}

    /**
     * @param string $value
     * @return void
     */
    public function set_Parameters($value) {}

}
