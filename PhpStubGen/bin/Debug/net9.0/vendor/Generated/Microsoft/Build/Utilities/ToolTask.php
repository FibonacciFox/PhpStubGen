<?php
declare(strict_types=1);

namespace Microsoft\Build\Utilities;

/**
 * Stub generated from .NET type Microsoft.Build.Utilities.ToolTask
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Base class used for tasks that spawn an executable. This class implements the ToolPath property which can be used to override the default path.
 */
abstract class ToolTask extends \Microsoft\Build\Utilities\Task implements \Microsoft\Build\Framework\IIncrementalTask, \Microsoft\Build\Framework\ICancelableTask
{
    /**
     * @var int
     * The return code of the spawned process. If the task logged any errors, but the process had an exit code of 0 (success), this will be set to -1.
     */
    public $ExitCode;

    /**
     * @var bool
     * When set to true, this task will yield the node when its task is executing.
     */
    public $YieldDuringToolExecution;

    /**
     * @var bool
     * When set to true, the tool task will create a batch file for the command-line and execute that using the command-processor, rather than executing the command directly.
     */
    public $UseCommandProcessor;

    /**
     * @var bool
     * When set to true, it passes /Q to the cmd.exe command line such that the command line does not get echo-ed on stdout
     */
    public $EchoOff;

    /**
     * @var string
     * Projects may set this to override a task's ToolName. Tasks may override this to prevent that.
     */
    public $ToolExe;

    /**
     * @var string
     * Project-visible property allows the user to override the path to the executable.
     */
    public $ToolPath;

    /**
     * @var string
     * Whether or not to use UTF8 encoding for the cmd file and console window. Values: Always, Never, Detect If set to Detect, the current code page will be used unless it cannot represent the Command string. In that case, UTF-8 is used.
     */
    public $UseUtf8Encoding;

    /**
     * @var array
     * Array of equals-separated pairs of environment variables that should be passed to the spawned executable, in addition to (or selectively overriding) the regular environment block.
     */
    public $EnvironmentVariables;

    /**
     * @var int
     * Project visible property that allows the user to specify an amount of time after which the task executable is terminated.
     */
    public $Timeout;

    /**
     * @var string
     * Task Parameter: Importance with which to log text from the standard out stream.
     */
    public $StandardOutputImportance;

    /**
     * @var string
     * Task Parameter: Importance with which to log text from the standard error stream.
     */
    public $StandardErrorImportance;

    /**
     * @var bool
     * Should ALL messages received on the standard error stream be logged as errors.
     */
    public $LogStandardErrorAsError;

    /**
     * @var bool
     */
    public $FailIfNotIncremental;

    /**
     * Cancels the process executing the task by asking it to close nicely, then after a short period, forcing termination.
     * @return void
     */
    public function Cancel() {}

    /**
     * This method invokes the tool with the given parameters.
     * @return bool true, if task executes successfully
     */
    public function Execute() {}

    /**
     * @param bool $value
     * @return void
     */
    public function set_FailIfNotIncremental($value) {}

}
