<?php
declare(strict_types=1);

namespace Pchp\Library;

/**
 * Stub generated from .NET type Pchp.Library.Shell
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class Shell
{
    /**
     * Gets a value of an environment variable associated with a current process.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $name A name of the variable.
     * @return string Current value of the variable.
     */
    public static function getenv($ctx, $name) {}

    /**
     * Sets an environment variable of the current process.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $setting String in format "{name}={value}".
     * @return bool
     */
    public static function putenv($ctx, $setting) {}

    /**
     * Escapes argument to be passed to shell command.
     * @param string $arg The argument to escape.
     * @return string On Windows platform, each occurence of double quote (") and ampersand (&) is replaced with a single space. The resulting string is then put into double quotes.  On Unix platform, each occurence of single quote (') is replaced with characters '\'''. The resulting string is then put into single quotes.
     */
    public static function escapeshellarg($arg) {}

    /**
     * Escape shell metacharacters in a specified shell command.
     * @param string $command The command to escape.
     * @return string
     */
    public static function escapeshellcmd($command) {}

    /**
     * Executes a shell command.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $command The command to execute.
     * @return string The last line of the output.
     */
    public static function exec($ctx, $command) {}

    /**
     * Executes a command and writes raw output to the output sink set on the current script context.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $command The command.
     * @return void
     */
    public static function passthru($ctx, $command) {}

    /**
     * Executes a command and writes output line by line to the output sink set on the current script context. Flushes output after each written line.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $command The command.
     * @return string Either the last line of the output or a null reference if the command fails (returns non-zero exit code).
     */
    public static function system($ctx, $command) {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @param string $command
     * @return string
     */
    public static function shell_exec($ctx, $command) {}

    /**
     * Gets options from the command line argument list.
     * @param string $options Each character in this string will be used as option characters and matched against options passed to the script starting with a single hyphen (-).   For example, an option string "x" recognizes an option -x.   Only a-z, A-Z and 0-9 are allowed.
     * @param \Pchp\Core\PhpArray $longopts An array of options. Each element in this array will be used as option strings and matched against options passed to the script starting with two hyphens (--).   For example, an longopts element "opt" recognizes an option --opt.
     * @return \Pchp\Core\PhpArray This function will return an array of option / argument pairs or FALSE  on failure.
     */
    public static function getopt($options, $longopts = null) {}

}
