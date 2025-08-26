<?php
declare(strict_types=1);

namespace Microsoft\Build\Utilities;

/**
 * Stub generated from .NET type Microsoft.Build.Utilities.Task
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * This helper base class provides default functionality for tasks. This class can only be instantiated in a derived form.
 */
abstract class Task implements \Microsoft\Build\Framework\ITask
{
    /**
     * @var \Microsoft\Build\Framework\IBuildEngine
     * The build engine automatically sets this property to allow tasks to call back into it.
     */
    public $BuildEngine;

    /**
     * @var \Microsoft\Build\Framework\IBuildEngine2
     * The build engine automatically sets this property to allow tasks to call back into it. This is a convenience property so that task authors inheriting from this class do not have to cast the value from IBuildEngine to IBuildEngine2.
     */
    public $BuildEngine2;

    /**
     * @var \Microsoft\Build\Framework\IBuildEngine3
     * Retrieves the  version of the build engine interface provided by the host.
     */
    public $BuildEngine3;

    /**
     * @var \Microsoft\Build\Framework\IBuildEngine4
     * Retrieves the  version of the build engine interface provided by the host.
     */
    public $BuildEngine4;

    /**
     * @var \Microsoft\Build\Framework\IBuildEngine5
     * Retrieves the  version of the build engine interface provided by the host.
     */
    public $BuildEngine5;

    /**
     * @var \Microsoft\Build\Framework\IBuildEngine6
     * Retrieves the  version of the build engine interface provided by the host.
     */
    public $BuildEngine6;

    /**
     * @var \Microsoft\Build\Framework\IBuildEngine7
     * Retrieves the  version of the build engine interface provided by the host.
     */
    public $BuildEngine7;

    /**
     * @var \Microsoft\Build\Framework\IBuildEngine8
     * Retrieves the  version of the build engine interface provided by the host.
     */
    public $BuildEngine8;

    /**
     * @var \Microsoft\Build\Framework\IBuildEngine9
     * Retrieves the  version of the build engine interface provided by the host.
     */
    public $BuildEngine9;

    /**
     * @var \Microsoft\Build\Framework\ITaskHost
     * The build engine sets this property if the host IDE has associated a host object with this particular task.
     */
    public $HostObject;

    /**
     * @var \Microsoft\Build\Utilities\TaskLoggingHelper
     * Gets an instance of a TaskLoggingHelper class containing task logging methods. The taskLoggingHelper is a MarshallByRef object which needs to have MarkAsInactive called if the parent task is making the appdomain and marshaling this object into it. If the appdomain is not unloaded at the end of the task execution and the MarkAsInactive method is not called this will result in a leak of the task instances in the appdomain the task was created within.
     */
    public $Log;

    /**
     * Must be implemented by derived class.
     * @return bool true, if successful
     */
    public function Execute() {}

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
