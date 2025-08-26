<?php
declare(strict_types=1);

namespace Pchp\Library;

/**
 * Stub generated from .NET type Pchp.Library.Processes
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class Processes
{
    /**
     * Starts a process and creates a pipe to its standard input or output.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $command The command.
     * @param string $mode Pipe open mode ("r" or "w").
     * @return \Pchp\Core\PhpResource Opened pipe or null on error.
     */
    public static function popen($ctx, $command, $mode) {}

    /**
     * Closes a pipe and a process opened by .
     * @param \Pchp\Core\PhpResource $pipeHandle The pipe handle returned by .
     * @return int An exit code of the process.
     */
    public static function pclose($pipeHandle) {}

    /**
     * Starts a process and optionally redirects its input/output/error streams to specified PHP streams.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $cmd The commandline to execute as string. Special characters have to be properly escaped, and proper quoting has to be applied.
     * @param \Pchp\Core\PhpArray $descriptorspec
     * @return \Pchp\Core\PhpResource Resource representing the process.
     */
    public static function proc_open($ctx, $cmd, $descriptorspec) {}

    /**
     * @param \Pchp\Core\PhpResource $process
     * @return int
     */
    public static function proc_close($process) {}

    /**
     * @param \Pchp\Core\PhpResource $process
     * @return \Pchp\Core\PhpArray "command"The command string that was passed to proc_open()"pid"process id"running"TRUE if the process is still running, FALSE if it has terminated"signaled"TRUE if the child process has been terminated by an uncaught signal. Always set to FALSE on Windows."stopped"TRUE if the child process has been stopped by a signal. Always set to FALSE on Windows."exitcode"the exit code returned by the process (which is only meaningful if running is FALSE)"termsig"the number of the signal that caused the child process to terminate its execution (only meaningful if signaled is TRUE)"stopsig"the number of the signal that caused the child process to stop its execution (only meaningful if stopped is TRUE)
     */
    public static function proc_get_status($process) {}

    /**
     * @param \Pchp\Core\PhpResource $process
     * @param int $signal
     * @return int
     */
    public static function proc_terminate($process, $signal = null) {}

    /**
     * @param int $priority
     * @return bool
     */
    public static function proc_nice($priority) {}

}
