<?php
declare(strict_types=1);

namespace Microsoft\Build\Utilities;

/**
 * Stub generated from .NET type Microsoft.Build.Utilities.FileTracker
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * This class contains utility functions to encapsulate launching and logging for the Tracker
 */
abstract class FileTracker
{
    /**
     * @method string FormatRootingMarker(\Microsoft\Build\Framework\ITaskItem $source, \Microsoft\Build\Framework\ITaskItem $output)
     * @method string FormatRootingMarker(array $sources)
     * @method string FormatRootingMarker(array $sources, array $outputs)
     * @method string CreateRootingMarkerResponseFile(string $rootMarker)
     * @method string EnsureFileTrackerOnPath(string $rootPath)
     * @method bool ForceOutOfProcTracking(\Microsoft\Build\Utilities\ExecutableType $toolType, string $dllName, string $cancelEventName)
     * @method string GetTrackerPath(\Microsoft\Build\Utilities\ExecutableType $toolType, string $rootPath)
     * @method string GetFileTrackerPath(\Microsoft\Build\Utilities\ExecutableType $toolType, string $rootPath)
     * @method string TrackerResponseFileArguments(string $dllName, string $intermediateDirectory, string $rootFiles, string $cancelEventName)
     * @method string TrackerArguments(string $command, string $arguments, string $dllName, string $intermediateDirectory, string $rootFiles, string $cancelEventName)
     * @method \System\Diagnostics\Process StartProcess(string $command, string $arguments, \Microsoft\Build\Utilities\ExecutableType $toolType, string $dllName, string $intermediateDirectory, string $rootFiles, string $cancelEventName)
     * @method \System\Diagnostics\Process StartProcess(string $command, string $arguments, \Microsoft\Build\Utilities\ExecutableType $toolType, string $dllName, string $intermediateDirectory, string $rootFiles)
     * @method \System\Diagnostics\Process StartProcess(string $command, string $arguments, \Microsoft\Build\Utilities\ExecutableType $toolType, string $intermediateDirectory, string $rootFiles)
     * @method \System\Diagnostics\Process StartProcess(string $command, string $arguments, \Microsoft\Build\Utilities\ExecutableType $toolType, string $rootFiles)
     */
    /**
     * Stops tracking file accesses.
     * @return void
     */
    public static function EndTrackingContext() {}

    /**
     * Resume tracking file accesses in the current tracking context.
     * @return void
     */
    public static function ResumeTracking() {}

    /**
     * Set the global thread count, and assign that count to the current thread.
     * @param int $threadCount
     * @return void
     */
    public static function SetThreadCount($threadCount) {}

    /**
     * Starts tracking file accesses.
     * @param string $intermediateDirectory The directory into which to write the tracking log files
     * @param string $taskName The name of the task calling this function, used to determine the names of the tracking log files
     * @return void
     */
    public static function StartTrackingContext($intermediateDirectory, $taskName) {}

    /**
     * Starts tracking file accesses, using the rooting marker in the response file provided.  To automatically generate a response file given a rooting marker, call FileTracker.CreateRootingMarkerResponseFile.
     * @param string $intermediateDirectory The directory into which to write the tracking log files
     * @param string $taskName The name of the task calling this function, used to determine the names of the tracking log files
     * @param string $rootMarkerResponseFile The path to the root marker response file.
     * @return void
     */
    public static function StartTrackingContextWithRoot($intermediateDirectory, $taskName, $rootMarkerResponseFile) {}

    /**
     * Stop tracking file accesses and get rid of the current tracking contexts.
     * @return void
     */
    public static function StopTrackingAndCleanup() {}

    /**
     * Temporarily suspend tracking of file accesses in the current tracking context.
     * @return void
     */
    public static function SuspendTracking() {}

    /**
     * Write tracking logs for all contexts and threads.
     * @param string $intermediateDirectory The directory into which to write the tracking log files
     * @param string $taskName The name of the task calling this function, used to determine the names of the tracking log files
     * @return void
     */
    public static function WriteAllTLogs($intermediateDirectory, $taskName) {}

    /**
     * Write tracking logs corresponding to the current tracking context.
     * @param string $intermediateDirectory The directory into which to write the tracking log files
     * @param string $taskName The name of the task calling this function, used to determine the names of the tracking log files
     * @return void
     */
    public static function WriteContextTLogs($intermediateDirectory, $taskName) {}

    /**
     * Test to see if the specified file is excluded from tracked dependencies
     * @param string $fileName Full path of the file to test
     * @return bool
     */
    public static function FileIsExcludedFromDependencies($fileName) {}

    /**
     * Test to see if the specified file is under the specified path
     * @param string $fileName Full path of the file to test
     * @param string $path Is the file under this full path?
     * @return bool
     */
    public static function FileIsUnderPath($fileName, $path) {}

    /**
     * Construct a rooting marker string from the ITaskItem array of primary sources.
     * @param \Microsoft\Build\Framework\ITaskItem $source An  containing information about the primary source.
     * @return string
     */
    public static function FormatRootingMarker($source) {}

    /**
     * Given a set of source files in the form of ITaskItem, creates a temporary response file containing the rooting marker that corresponds to those sources.
     * @param array $sources ITaskItem array of primary sources.
     * @return string The response file path.
     */
    public static function CreateRootingMarkerResponseFile($sources) {}

    /**
     * Prepends the path to the appropriate FileTracker assembly to the PATH environment variable.  Used for inproc tracking, or when the .NET Framework may not be on the PATH.
     * @return string The old value of PATH
     */
    public static function EnsureFileTrackerOnPath() {}

    /**
     * Searches %PATH% for the location of Tracker.exe, and returns the first path that matches.
     * @return string The full path to Tracker.exe, or  if a matching path is not found.
     */
    public static function FindTrackerOnPath() {}

    /**
     * Determines whether we must track out-of-proc, or whether inproc tracking will work.
     * @param \Microsoft\Build\Utilities\ExecutableType $toolType The executable type for the tool being tracked
     * @return bool True if we need to track out-of-proc, false if inproc tracking is OK
     */
    public static function ForceOutOfProcTracking($toolType) {}

    /**
     * Given the ExecutableType of the tool being wrapped and information that we know about our current bitness, figures out and returns the path to the correct Tracker.exe.
     * @param \Microsoft\Build\Utilities\ExecutableType $toolType The  of the tool being wrapped
     * @return string
     */
    public static function GetTrackerPath($toolType) {}

    /**
     * Given the ExecutableType of the tool being wrapped and information that we know about our current bitness, figures out and returns the path to the correct FileTracker.dll.
     * @param \Microsoft\Build\Utilities\ExecutableType $toolType The  of the tool being wrapped
     * @return string
     */
    public static function GetFileTrackerPath($toolType) {}

    /**
     * This method constructs the correct Tracker.exe response file arguments from its parameters
     * @param string $dllName The name of the dll that will do the tracking
     * @param string $intermediateDirectory Intermediate directory where tracking logs will be written
     * @param string $rootFiles Rooting marker
     * @return string The arguments as a string
     */
    public static function TrackerResponseFileArguments($dllName, $intermediateDirectory, $rootFiles) {}

    /**
     * This method constructs the correct Tracker.exe command arguments from its parameters
     * @param string $command The command to track
     * @param string $arguments The command to track's arguments
     * @return string The arguments as a string
     */
    public static function TrackerCommandArguments($command, $arguments) {}

    /**
     * This method constructs the correct Tracker.exe arguments from its parameters
     * @param string $command The command to track
     * @param string $arguments The command to track's arguments
     * @param string $dllName The name of the dll that will do the tracking
     * @param string $intermediateDirectory Intermediate directory where tracking logs will be written
     * @param string $rootFiles Rooting marker
     * @return string The arguments as a string
     */
    public static function TrackerArguments($command, $arguments, $dllName, $intermediateDirectory, $rootFiles) {}

    /**
     * Start the process; tracking the command.
     * @param string $command The command to track
     * @param string $arguments The command to track's arguments
     * @param \Microsoft\Build\Utilities\ExecutableType $toolType The type of executable the wrapped tool is
     * @return \System\Diagnostics\Process Process instance
     */
    public static function StartProcess($command, $arguments, $toolType) {}

}
