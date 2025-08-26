<?php
declare(strict_types=1);

namespace Microsoft\Build\Utilities;

/**
 * Stub generated from .NET type Microsoft.Build.Utilities.CommandLineBuilder
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * (1) Make sure values containing hyphens are quoted (RC at least requires this) (2) Escape any embedded quotes. -- Literal double quotes should be written in the form \" not "" -- Backslashes falling just before doublequotes must be doubled. -- Literal double quotes can only occur in pairs (you cannot pass a single literal double quote)  -- Functional double quotes (for example to handle spaces) are best put around both name and value  in switches like /Dname=value.
 */
class CommandLineBuilder
{
    /**
     * @var int
     * Returns the length of the current command
     */
    public $Length;

    /**
     * @method void AppendFileNameIfNotNull(\Microsoft\Build\Framework\ITaskItem $fileItem)
     * @method void AppendFileNamesIfNotNull(array $fileItems, string $delimiter)
     * @method void AppendSwitchIfNotNull(string $switchName, \Microsoft\Build\Framework\ITaskItem $parameter)
     * @method void AppendSwitchIfNotNull(string $switchName, array $parameters, string $delimiter)
     * @method void AppendSwitchIfNotNull(string $switchName, array $parameters, string $delimiter)
     * @method void AppendSwitchUnquotedIfNotNull(string $switchName, \Microsoft\Build\Framework\ITaskItem $parameter)
     * @method void AppendSwitchUnquotedIfNotNull(string $switchName, array $parameters, string $delimiter)
     * @method void AppendSwitchUnquotedIfNotNull(string $switchName, array $parameters, string $delimiter)
     */
    /**
     * Return the command-line as a string.
     * @return string
     */
    public function ToString() {}

    /**
     * Appends a string. No quotes are added. This method does not append a space to the command line before executing.
     * @param string $textToAppend The string to append
     * @return void
     */
    public function AppendTextUnquoted($textToAppend) {}

    /**
     * Appends a file name quoting it if necessary. This method appends a space to the command line (if it's not currently empty) before the file name.
     * @param string $fileName File name to append, if it's null this method has no effect
     * @return void
     */
    public function AppendFileNameIfNotNull($fileName) {}

    /**
     * Appends array of file name strings, quoting them if necessary, delimited by a delimiter. This method appends a space to the command line (if it's not currently empty) before the file names.
     * @param array $fileNames File names to append, if it's null this method has no effect
     * @param string $delimiter The delimiter between file names
     * @return void
     */
    public function AppendFileNamesIfNotNull($fileNames, $delimiter) {}

    /**
     * Appends a command-line switch that has no separate value, without any quoting. This method appends a space to the command line (if it's not currently empty) before the switch.
     * @param string $switchName The switch to append to the command line, may not be null
     * @return void
     */
    public function AppendSwitch($switchName) {}

    /**
     * Appends a command-line switch that takes a single string parameter, quoting the parameter if necessary. This method appends a space to the command line (if it's not currently empty) before the switch.
     * @param string $switchName The switch to append to the command line, may not be null
     * @param string $parameter Switch parameter to append, quoted if necessary. If null, this method has no effect.
     * @return void
     */
    public function AppendSwitchIfNotNull($switchName, $parameter) {}

    /**
     * Appends the literal parameter without trying to quote. This method appends a space to the command line (if it's not currently empty) before the switch.
     * @param string $switchName The switch to append to the command line, may not be null
     * @param string $parameter Switch parameter to append, not quoted. If null, this method has no effect.
     * @return void
     */
    public function AppendSwitchUnquotedIfNotNull($switchName, $parameter) {}

}
