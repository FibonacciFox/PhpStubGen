<?php
declare(strict_types=1);

namespace Microsoft\Build\Utilities;

/**
 * Stub generated from .NET type Microsoft.Build.Utilities.TaskLoggingHelper
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Helper logging class - contains all the logging methods used by tasks. A TaskLoggingHelper object is passed to every task by MSBuild. For tasks that derive from the Task class, it is provided in the Log property. This class is thread safe: tasks can log from any threads.
 */
class TaskLoggingHelper extends \System\MarshalByRefObject
{
    /**
     * @var \System\Resources\ResourceManager
     * Used to load culture-specific resources. Derived classes should register their resources either during construction, or via this property, if they have localized strings.
     */
    public $TaskResources;

    /**
     * @var string
     * Gets or sets the prefix used to compose help keywords from string resource names.
     */
    public $HelpKeywordPrefix;

    /**
     * @var bool
     * Has the task logged any errors through this logging helper object?
     */
    public $HasLoggedErrors;

    /**
     * @var bool
     * Returns  if the build is configured to log all task inputs.
     */
    public $IsTaskInputLoggingEnabled;

    /**
     * @method void LogMessage(\Microsoft\Build\Framework\MessageImportance $importance, string $message, array $messageArgs)
     * @method void LogMessage(string $subcategory, string $code, string $helpKeyword, string $file, int $lineNumber, int $columnNumber, int $endLineNumber, int $endColumnNumber, \Microsoft\Build\Framework\MessageImportance $importance, string $message, array $messageArgs)
     * @method void LogMessageFromResources(\Microsoft\Build\Framework\MessageImportance $importance, string $messageResourceName, array $messageArgs)
     * @method void LogCommandLine(\Microsoft\Build\Framework\MessageImportance $importance, string $commandLine)
     * @method void LogError(string $subcategory, string $errorCode, string $helpKeyword, string $file, int $lineNumber, int $columnNumber, int $endLineNumber, int $endColumnNumber, string $message, array $messageArgs)
     * @method void LogError(string $subcategory, string $errorCode, string $helpKeyword, string $helpLink, string $file, int $lineNumber, int $columnNumber, int $endLineNumber, int $endColumnNumber, string $message, array $messageArgs)
     * @method void LogErrorFromResources(string $subcategoryResourceName, string $errorCode, string $helpKeyword, string $file, int $lineNumber, int $columnNumber, int $endLineNumber, int $endColumnNumber, string $messageResourceName, array $messageArgs)
     * @method void LogErrorWithCodeFromResources(string $subcategoryResourceName, string $file, int $lineNumber, int $columnNumber, int $endLineNumber, int $endColumnNumber, string $messageResourceName, array $messageArgs)
     * @method void LogErrorFromException(\System\Exception $exception, bool $showStackTrace)
     * @method void LogErrorFromException(\System\Exception $exception, bool $showStackTrace, bool $showDetail, string $file)
     * @method void LogWarning(string $subcategory, string $warningCode, string $helpKeyword, string $file, int $lineNumber, int $columnNumber, int $endLineNumber, int $endColumnNumber, string $message, array $messageArgs)
     * @method void LogWarning(string $subcategory, string $warningCode, string $helpKeyword, string $helpLink, string $file, int $lineNumber, int $columnNumber, int $endLineNumber, int $endColumnNumber, string $message, array $messageArgs)
     * @method void LogWarningFromResources(string $subcategoryResourceName, string $warningCode, string $helpKeyword, string $file, int $lineNumber, int $columnNumber, int $endLineNumber, int $endColumnNumber, string $messageResourceName, array $messageArgs)
     * @method void LogWarningWithCodeFromResources(string $subcategoryResourceName, string $file, int $lineNumber, int $columnNumber, int $endLineNumber, int $endColumnNumber, string $messageResourceName, array $messageArgs)
     * @method void LogWarningFromException(\System\Exception $exception, bool $showStackTrace)
     * @method bool LogMessagesFromFile(string $fileName, \Microsoft\Build\Framework\MessageImportance $messageImportance)
     */
    /**
     * Loads the specified resource string and optionally formats it using the given arguments. The current thread's culture is used for formatting.  Requires the owner task to have registered its resources either via the Task (or TaskMarshalByRef) base class constructor, or the Task.TaskResources (or AppDomainIsolatedTask.TaskResources) property.  Thread safe.
     * @param string $resourceName The name of the string resource to load.
     * @param array $args Optional arguments for formatting the loaded string.
     * @return string The formatted string.
     */
    public function FormatResourceString($resourceName, $args) {}

    /**
     * Formats the given string using the variable arguments passed in. The current thread's culture is used for formatting. Thread safe.
     * @param string $unformatted The string to format.
     * @param array $args Arguments for formatting.
     * @return string The formatted string.
     */
    public function FormatString($unformatted, $args) {}

    /**
     * Get the message from resource in task library. Thread safe.
     * @param string $resourceName The resource name.
     * @return string The message from resource.
     */
    public function GetResourceMessage($resourceName) {}

    /**
     * Returns true if a message of given importance should be logged because it is possible that a logger consuming it exists.
     * @param \Microsoft\Build\Framework\MessageImportance $importance The importance to check.
     * @return bool True if messages of the given importance should be logged, false if it's guaranteed that such messages would be ignored.
     */
    public function LogsMessagesOfImportance($importance) {}

    /**
     * Logs a message using the specified string. Thread safe.
     * @param string $message The message string.
     * @param array $messageArgs Optional arguments for formatting the message string.
     * @return void
     */
    public function LogMessage($message, $messageArgs) {}

    /**
     * Logs a critical message using the specified string and other message details. Thread safe.
     * @param string $subcategory Description of the warning type (can be null).
     * @param string $code Message code (can be null).
     * @param string $helpKeyword The help keyword for the host IDE (can be null).
     * @param string $file The path to the file causing the message (can be null).
     * @param int $lineNumber The line in the file causing the message (set to zero if not available).
     * @param int $columnNumber The column in the file causing the message (set to zero if not available).
     * @param int $endLineNumber The last line of a range of lines in the file causing the message (set to zero if not available).
     * @param int $endColumnNumber The last column of a range of columns in the file causing the message (set to zero if not available).
     * @param string $message The message string.
     * @param array $messageArgs Optional arguments for formatting the message string.
     * @return void
     */
    public function LogCriticalMessage($subcategory, $code, $helpKeyword, $file, $lineNumber, $columnNumber, $endLineNumber, $endColumnNumber, $message, $messageArgs) {}

    /**
     * Logs a message using the specified resource string. Thread safe.
     * @param string $messageResourceName The name of the string resource to load.
     * @param array $messageArgs Optional arguments for formatting the loaded string.
     * @return void
     */
    public function LogMessageFromResources($messageResourceName, $messageArgs) {}

    /**
     * Logs a file generated from the given data.
     * @param string $filePath The file path relative to the currecnt project.
     * @param string $content The content of the file.
     * @return void
     */
    public function LogIncludeGeneratedFile($filePath, $content) {}

    /**
     * Flatten the inner exception message
     * @param \System\Exception $e Exception to flatten.
     * @return string
     */
    public static function GetInnerExceptionMessageString($e) {}

    /**
     * Small helper for logging the custom ExternalProjectStarted build event Thread safe.
     * @param string $message text message
     * @param string $helpKeyword help keyword
     * @param string $projectFile project name
     * @param string $targetNames targets we are going to build (empty indicates default targets)
     * @return void
     */
    public function LogExternalProjectStarted($message, $helpKeyword, $projectFile, $targetNames) {}

    /**
     * Small helper for logging the custom ExternalProjectFinished build event. Thread safe.
     * @param string $message text message
     * @param string $helpKeyword help keyword
     * @param string $projectFile project name
     * @param bool $succeeded true indicates project built successfully
     * @return void
     */
    public function LogExternalProjectFinished($message, $helpKeyword, $projectFile, $succeeded) {}

    /**
     * Logs the command line for a task's underlying tool/executable/shell command. Thread safe.
     * @param string $commandLine The command line string.
     * @return void
     */
    public function LogCommandLine($commandLine) {}

    /**
     * Logs an error using the specified string. Thread safe.
     * @param string $message The message string.
     * @param array $messageArgs Optional arguments for formatting the message string.
     * @return void
     */
    public function LogError($message, $messageArgs) {}

    /**
     * Logs an error using the specified resource string. Thread safe.
     * @param string $messageResourceName The name of the string resource to load.
     * @param array $messageArgs Optional arguments for formatting the loaded string.
     * @return void
     */
    public function LogErrorFromResources($messageResourceName, $messageArgs) {}

    /**
     * Logs an error using the specified resource string. If the message has an error code prefixed to it, the code is extracted and logged with the message. If a help keyword prefix has been provided, a help keyword for the host IDE is also logged with the message. The help keyword is composed by appending the string resource name to the prefix.  A task can provide a help keyword prefix either via the Task (or TaskMarshalByRef) base class constructor, or the Task.HelpKeywordPrefix (or AppDomainIsolatedTask.HelpKeywordPrefix) property.  Thread safe.
     * @param string $messageResourceName The name of the string resource to load.
     * @param array $messageArgs Optional arguments for formatting the loaded string.
     * @return void
     */
    public function LogErrorWithCodeFromResources($messageResourceName, $messageArgs) {}

    /**
     * Logs an error using the message from the given exception context. No callstack will be shown. Thread safe.
     * @param \System\Exception $exception Exception to log.
     * @return void
     */
    public function LogErrorFromException($exception) {}

    /**
     * Logs a warning using the specified string. Thread safe.
     * @param string $message The message string.
     * @param array $messageArgs Optional arguments for formatting the message string.
     * @return void
     */
    public function LogWarning($message, $messageArgs) {}

    /**
     * Logs a warning using the specified resource string. Thread safe.
     * @param string $messageResourceName The name of the string resource to load.
     * @param array $messageArgs Optional arguments for formatting the loaded string.
     * @return void
     */
    public function LogWarningFromResources($messageResourceName, $messageArgs) {}

    /**
     * Logs a warning using the specified resource string. If the message has a warning code prefixed to it, the code is extracted and logged with the message. If a help keyword prefix has been provided, a help keyword for the host IDE is also logged with the message. The help keyword is composed by appending the string resource name to the prefix.  A task can provide a help keyword prefix either via the Task (or TaskMarshalByRef) base class constructor, or the Task.HelpKeywordPrefix (or AppDomainIsolatedTask.HelpKeywordPrefix) property.  Thread safe.
     * @param string $messageResourceName The name of the string resource to load.
     * @param array $messageArgs Optional arguments for formatting the loaded string.
     * @return void
     */
    public function LogWarningWithCodeFromResources($messageResourceName, $messageArgs) {}

    /**
     * Logs a warning using the message from the given exception context. Thread safe.
     * @param \System\Exception $exception Exception to log.
     * @return void
     */
    public function LogWarningFromException($exception) {}

    /**
     * Logs errors/warnings/messages for each line of text in the given file. Errors/warnings are only logged for lines that fit a particular (canonical) format -- the remaining lines are treated as messages. Thread safe.
     * @param string $fileName The file to log from.
     * @return bool true, if any errors were logged
     */
    public function LogMessagesFromFile($fileName) {}

    /**
     * Logs errors/warnings/messages for each line of text in the given stream. Errors/warnings are only logged for lines that fit a particular (canonical) format -- the remaining lines are treated as messages. Thread safe.
     * @param \System\IO\TextReader $stream The stream to log from.
     * @param \Microsoft\Build\Framework\MessageImportance $messageImportance The importance level for messages that are neither errors nor warnings.
     * @return bool true, if any errors were logged
     */
    public function LogMessagesFromStream($stream, $messageImportance) {}

    /**
     * Logs an error/warning/message from the given line of text. Errors/warnings are only logged for lines that fit a particular (canonical) format -- all other lines are treated as messages. Thread safe.
     * @param string $lineOfText The line of text to log from.
     * @param \Microsoft\Build\Framework\MessageImportance $messageImportance The importance level for messages that are neither errors nor warnings.
     * @return bool true, if an error was logged
     */
    public function LogMessageFromText($lineOfText, $messageImportance) {}

    /**
     * InitializeLifetimeService is called when the remote object is activated. This method will determine how long the lifetime for the object will be. Thread safe. However, InitializeLifetimeService and MarkAsInactive should only be called in that order, together or not at all, and no more than once.
     * @return \System\Object The lease object to control this object's lifetime.
     */
    public function InitializeLifetimeService() {}

    /**
     * Notifies this object that its work is done. Thread safe. However, InitializeLifetimeService and MarkAsInactive should only be called in that order, together or not at all, and no more than once.
     * @return void
     */
    public function MarkAsInactive() {}

}
