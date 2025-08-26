<?php
declare(strict_types=1);

namespace Microsoft\Build\Utilities;

/**
 * Stub generated from .NET type Microsoft.Build.Utilities.AppDomainIsolatedTask
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * This class provides the same functionality as the Task class, but derives from MarshalByRefObject so that it can be instantiated in its own app domain.
 */
abstract class AppDomainIsolatedTask extends \System\MarshalByRefObject implements \Microsoft\Build\Framework\ITask
{
    /**
     * @var \Microsoft\Build\Framework\IBuildEngine
     * The build engine automatically sets this property to allow tasks to call back into it.
     */
    public $BuildEngine;

    /**
     * @var \Microsoft\Build\Framework\ITaskHost
     * The build engine sets this property if the host IDE has associated a host object with this particular task.
     */
    public $HostObject;

    /**
     * @var \Microsoft\Build\Utilities\TaskLoggingHelper
     * Gets an instance of a TaskLoggingHelper class containing task logging methods.
     */
    public $Log;

    /**
     * Must be implemented by derived class.
     * @return bool true, if successful
     */
    public function Execute() {}

    /**
     * Overridden to give tasks deriving from this class infinite lease time. Otherwise we end up with a limited lease (5 minutes I think) and task instances can expire if they take long time processing.
     * @return \System\Object
     */
    public function InitializeLifetimeService() {}

    /**
     * @return \Microsoft\Build\Framework\IBuildEngine
     */
    public function get_BuildEngine() {}

    /**
     * @param \Microsoft\Build\Framework\IBuildEngine $value
     * @return void
     */
    public function set_BuildEngine($value) {}

    /**
     * @return \Microsoft\Build\Framework\ITaskHost
     */
    public function get_HostObject() {}

    /**
     * @param \Microsoft\Build\Framework\ITaskHost $value
     * @return void
     */
    public function set_HostObject($value) {}

}
