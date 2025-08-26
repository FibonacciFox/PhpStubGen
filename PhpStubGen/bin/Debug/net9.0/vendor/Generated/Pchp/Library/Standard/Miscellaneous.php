<?php
declare(strict_types=1);

namespace Pchp\Library\Standard;

/**
 * Stub generated from .NET type Pchp.Library.Standard.Miscellaneous
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class Miscellaneous
{
    /**
     * @method \Pchp\Core\PhpValue microtime(bool $returnDouble)
     * @method \System\Object gettimeofday(\Pchp\Core\Context $ctx, bool $returnDouble)
     * @method bool version_compare(string $version1, string $version2, string $operator)
     */
    /**
     * Returns the string "msec sec" where sec is the current time measured in the number of seconds since the Unix Epoch (0:00:00 January 1, 1970 GMT), and msec is the microseconds part.
     * @return string String containing number of miliseconds, space and number of seconds.
     */
    public static function microtime() {}

    /**
     * Get the system's high resolution time.
     * @param bool $get_as_number Whether the high resolution time should be returned as array or number. Default is to return the value as array.
     * @return \Pchp\Core\PhpValue Returns nanoseconds of internal system counter. If  is false, the return value is split to array [seconds, nanoseconds].
     */
    public static function hrtime($get_as_number = null) {}

    /**
     * Gets time information.
     * @param \Pchp\Core\Context $ctx
     * @return \Pchp\Core\PhpArray Associative array
     */
    public static function gettimeofday($ctx) {}

    /**
     * Gets the name of the current user.
     * @return string The name of the current user.
     */
    public static function get_current_user() {}

    /**
     * Retrieves specific version information about OS.
     * @param string $mode 'a'This is the default. Contains all modes in the sequence "s n r v m".'s'Operating system name, e.g. "Windows NT", "Windows 9x".'n'Host name, e.g. "www.php-compiler.net".'r'Release name, e.g. "5.1".'v'Version information. Varies a lot between operating systems, e.g. "build 2600".'m'Machine type. eg. "i586".
     * @return string OS version.
     */
    public static function php_uname($mode = null) {}

    /**
     * Retrieves the size of the current process working set in bytes.
     * @param bool $real_usage "Set this to TRUE to get the real size of memory allocated from system. If not set or FALSE only the memory used by emalloc() is reported."
     * @return int The size.
     */
    public static function memory_get_usage($real_usage = null) {}

    /**
     * Returns the peak of memory, in bytes, that's been allocated to the PHP script.
     * @param bool $real_usage Set this to TRUE to get the real size of memory allocated from system. If not set or FALSE only the memory used by emalloc() is reported.
     * @return int The size.
     */
    public static function memory_get_peak_usage($real_usage = null) {}

    /**
     * Returns the type of web server interface.
     * @param \Pchp\Core\Context $ctx
     * @return string The "isapi" string if runned under webserver (ASP.NET works via ISAPI) or "cli" otherwise.
     */
    public static function php_sapi_name($ctx) {}

    /**
     * Returns the PID of the current process.
     * @return int The PID.
     */
    public static function getmypid() {}

    /**
     * Return the process identifier of the current process.
     * @return int
     */
    public static function posix_getpid() {}

    /**
     * Gets time of last page modification.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @return int The UNIX timestamp or -1 on error.
     */
    public static function getlastmod($ctx) {}

    /**
     * Not supported.
     * @return int Zero.
     */
    public static function getmyuid() {}

    /**
     * gethostname() gets the standard host name for the local machine.
     * @return string Returns a string with the hostname on success, otherwise FALSE is returned.
     */
    public static function gethostname() {}

    /**
     * This function flushes all response data to the client and finishes the request. This allows for time consuming tasks to be performed without leaving the connection to the client open.
     * @param \Pchp\Core\Context $ctx
     * @return bool
     */
    public static function fastcgi_finish_request($ctx) {}

    /**
     * Returns a unique identifier for the current thread.
     * @return int
     */
    public static function zend_thread_id() {}

    /**
     * @param string $extension
     * @return string
     */
    public static function phpversion($extension = null) {}

    /**
     * Compares two "PHP-standardized" version number strings.
     * @param string $version1
     * @param string $version2
     * @return int
     */
    public static function version_compare($version1, $version2) {}

    /**
     * Loads extension dynamically.
     * @param string $library
     * @return bool
     */
    public static function dl($library) {}

    /**
     * Delay execution in microseconds.
     * @param int $micro_seconds
     * @return void
     */
    public static function usleep($micro_seconds) {}

    /**
     * Delay execution.
     * @param int $seconds
     * @return int
     */
    public static function sleep($seconds) {}

    /**
     * Delay for a number of seconds and nanoseconds.
     * @param int $seconds
     * @param int $nanoseconds
     * @return bool
     */
    public static function time_nanosleep($seconds, $nanoseconds) {}

    /**
     * Makes the script sleep until the specified .
     * @param float $timestamp The timestamp when the script should wake.
     * @return bool Returns TRUE on success or FALSE on failure.
     */
    public static function time_sleep_until($timestamp) {}

    /**
     * Checks the given  and take appropriate action if its result is FALSE.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param \Pchp\Core\PhpValue $assertion
     * @param \Pchp\Core\PhpValue $action
     * @return bool Assertion value.
     */
    public static function assert($ctx, $assertion, $action = null) {}

}
