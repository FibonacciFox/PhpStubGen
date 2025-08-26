<?php
declare(strict_types=1);

namespace Peachpie\Library\Network;

/**
 * Stub generated from .NET type Peachpie.Library.Network.CURLFunctions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class CURLFunctions
{
    /**
     * Create a CURLFile object.
     * @param string $filename
     * @param string $mimetype
     * @param string $postname
     * @return \Peachpie\Library\Network\CURLFile
     */
    public static function curl_file_create($filename, $mimetype = null, $postname = null) {}

    /**
     * @param string $url
     * @return \Peachpie\Library\Network\CURLResource
     */
    public static function curl_init($url = null) {}

    /**
     * Close a cURL session.
     * @param \Pchp\Core\Context $ctx
     * @param \Peachpie\Library\Network\CURLResource $ch
     * @return void
     */
    public static function curl_close($ctx, $ch) {}

    /**
     * Reset all options set on the given cURL handle to the default values.
     * @param \Peachpie\Library\Network\CURLResource $ch
     * @return void
     */
    public static function curl_reset($ch) {}

    /**
     * Sets an option on the given cURL session handle.
     * @param \System\RuntimeTypeHandle $callerCtx
     * @param \Peachpie\Library\Network\CURLResource $ch
     * @param int $option
     * @param \Pchp\Core\PhpValue $value
     * @return bool
     */
    public static function curl_setopt($callerCtx, $ch, $option, $value) {}

    /**
     * URL encodes the given string.
     * @param \Peachpie\Library\Network\CURLResource $ch
     * @param string $str
     * @return string
     */
    public static function curl_escape($ch, $str) {}

    /**
     * Decodes the given URL encoded string.
     * @param \Peachpie\Library\Network\CURLResource $ch
     * @param string $str
     * @return string
     */
    public static function curl_unescape($ch, $str) {}

    /**
     * Gets cURL version information.
     * @param int $version Ignored. Should be set to the version of this functionality by the time you write your program. This way, libcurl will always return a proper struct that your program understands, while programs in the future might get a different struct. CURLVERSION_NOW will be the most recent one for the library you have installed.
     * @return \Pchp\Core\PhpArray Array with version information.
     */
    public static function curl_version($version = null) {}

    /**
     * Set multiple options for a cURL transfer.
     * @param \System\RuntimeTypeHandle $callerCtx
     * @param \Peachpie\Library\Network\CURLResource $ch
     * @param \Pchp\Core\PhpArray $options
     * @return bool
     */
    public static function curl_setopt_array($callerCtx, $ch, $options) {}

    /**
     * Return the last error number.
     * @param \Peachpie\Library\Network\CURLResource $ch
     * @return int
     */
    public static function curl_errno($ch) {}

    /**
     * Return a string containing the last error for the current session.
     * @param \Peachpie\Library\Network\CURLResource $ch
     * @return string
     */
    public static function curl_error($ch) {}

    /**
     * Get information regarding a specific transfer.
     * @param \Peachpie\Library\Network\CURLResource $ch
     * @param int $option
     * @return \Pchp\Core\PhpValue
     */
    public static function curl_getinfo($ch, $option = null) {}

    /**
     * Perform a cURL session.
     * @param \Pchp\Core\Context $ctx
     * @param \Peachpie\Library\Network\CURLResource $ch
     * @return \Pchp\Core\PhpValue
     */
    public static function curl_exec($ctx, $ch) {}

    /**
     * Return the content of a cURL handle if  is set.
     * @param \Peachpie\Library\Network\CURLResource $ch
     * @return \Pchp\Core\PhpValue
     */
    public static function curl_multi_getcontent($ch) {}

    /**
     * Return a new cURL multi handle.
     * @return \Peachpie\Library\Network\CURLMultiResource
     */
    public static function curl_multi_init() {}

    /**
     * Close a set of cURL handles.
     * @param \Peachpie\Library\Network\CURLMultiResource $mh
     * @return void
     */
    public static function curl_multi_close($mh) {}

    /**
     * Add a normal cURL handle to a cURL multi handle.
     * @param \Peachpie\Library\Network\CURLMultiResource $mh
     * @param \Peachpie\Library\Network\CURLResource $ch
     * @return int
     */
    public static function curl_multi_add_handle($mh, $ch) {}

    /**
     * Remove a multi handle from a set of cURL handles
     * @param \Peachpie\Library\Network\CURLMultiResource $mh
     * @param \Peachpie\Library\Network\CURLResource $ch
     * @return int
     */
    public static function curl_multi_remove_handle($mh, $ch) {}

    /**
     * Get information about the current transfers.
     * @param \Peachpie\Library\Network\CURLMultiResource $mh
     * @return \Pchp\Core\PhpArray
     */
    public static function curl_multi_info_read($mh) {}

    /**
     * Wait for activity on any curl_multi connection.
     * @param \Peachpie\Library\Network\CURLMultiResource $mh
     * @param float $timeout
     * @return int
     */
    public static function curl_multi_select($mh, $timeout = null) {}

    /**
     * Return the last multi curl error number.
     * @param \Peachpie\Library\Network\CURLMultiResource $mh
     * @return int
     */
    public static function curl_multi_errno($mh) {}

    /**
     * Return string describing error code.
     * @param \Peachpie\Library\Network\CurlMultiErrors $errornum
     * @return string
     */
    public static function curl_multi_strerror($errornum) {}

    /**
     * Set an option for the cURL multi handle.
     * @param \Peachpie\Library\Network\CURLMultiResource $sh
     * @param int $option
     * @param \Pchp\Core\PhpValue $value
     * @return bool
     */
    public static function curl_multi_setopt($sh, $option, $value) {}

}
