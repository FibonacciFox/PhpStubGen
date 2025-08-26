<?php
declare(strict_types=1);

namespace Pchp\Library;

/**
 * Stub generated from .NET type Pchp.Library.Web
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class Web
{
    /**
     * @method \Pchp\Core\PhpValue parse_url(string $url, int $component)
     * @method bool setcookie(\Pchp\Core\Context $ctx, string $name, string $value, \Pchp\Core\PhpArray $options)
     * @method bool setcookie(\Pchp\Core\Context $ctx, string $name, string $value, int $expire, string $path, string $domain, bool $secure, bool $httponly)
     * @method bool setrawcookie(\Pchp\Core\Context $ctx, string $name, string $value, \Pchp\Core\PhpArray $options)
     * @method bool setrawcookie(\Pchp\Core\Context $ctx, string $name, string $value, int $expire, string $path, string $domain, bool $secure, bool $httponly)
     * @method bool ignore_user_abort(\Pchp\Core\Context $ctx, bool $value)
     */
    /**
     * @param string $str
     * @param bool $strict
     * @return \Pchp\Core\PhpString
     */
    public static function base64_decode($str, $strict = null) {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\PhpString $str
     * @return string
     */
    public static function base64_encode($ctx, $str) {}

    /**
     * Parses an URL and returns its components.
     * @param string $url The URL string with format {scheme}://{user}:{pass}@{host}:{port}{path}?{query}#{fragment} or {schema}:{path}?{query}#{fragment}.
     * @return \Pchp\Core\PhpArray An array which keys are names of components (stated in URL string format in curly braces, e.g."schema") and values are components themselves.
     */
    public static function parse_url($url) {}

    /**
     * Parses a string as if it were the query string passed via an URL and sets variables in the current scope.
     * @param \Pchp\Core\PhpArray $locals Array of local variables passed from runtime, will be filled with parsed variables. Must not be null.
     * @param string $str The string to parse.
     * @return void
     */
    public static function parse_str($locals, $str) {}

    /**
     * Sends a cookie with specified name, and value.
     * @param \Pchp\Core\Context $ctx
     * @param string $name
     * @param string $value
     * @return bool
     */
    public static function setcookie($ctx, $name, $value = null) {}

    /**
     * The same as  except for that value is not d.
     * @param \Pchp\Core\Context $ctx
     * @param string $name
     * @param string $value
     * @return bool
     */
    public static function setrawcookie($ctx, $name, $value = null) {}

    /**
     * Adds a specified header to the current response.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $str The header to be added.
     * @param bool $replace Whether the header should be replaced if there is already one with the same name. Replacement not supported (ignored since 5.1.2)
     * @param int $http_response_code Sets the response status code.
     * @return void
     */
    public static function header($ctx, $str, $replace = null, $http_response_code = null) {}

    /**
     * Removes an HTTP header previously set using header().
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $name The header name to be removed or null to remove all headers. Note: This parameter is case-insensitive.
     * @return void
     */
    public static function header_remove($ctx, $name = null) {}

    /**
     * Get or Set the HTTP response code.
     * @param \Pchp\Core\Context $ctx
     * @param int $response_code
     * @return int
     */
    public static function http_response_code($ctx, $response_code = null) {}

    /**
     * Checks whether all headers has been sent.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @return bool Whether headers has already been sent.
     */
    public static function headers_sent($ctx) {}

    /**
     * headers_list() will return a list of headers to be sent to the browser / client. To determine whether or not these headers have been sent yet, use headers_sent().
     * @param \Pchp\Core\Context $ctx
     * @return \Pchp\Core\PhpArray
     */
    public static function headers_list($ctx) {}

    /**
     * Registers a function that will be called when PHP starts sending output.
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\IPhpCallable $callback
     * @return bool
     */
    public static function header_register_callback($ctx, $callback) {}

    /**
     * Generates a URL-encoded query string from the associative (or indexed) array provided.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param \Pchp\Core\PhpValue $formData The array form may be a simple one-dimensional structure, or an array of arrays (who in turn may contain other arrays).
     * @param string $numericPrefix If numeric indices are used in the base array and this parameter is provided, it will be prepended to the numeric index for elements in the base array only. This is meant to allow for legal variable names when the data is decoded by PHP or another CGI application later on.
     * @param string $argSeparator arg_separator.output is used to separate arguments, unless this parameter is specified, and is then used.
     * @param int $encType
     * @return string Returns a URL-encoded string
     */
    public static function http_build_query($ctx, $formData, $numericPrefix = null, $argSeparator = null, $encType = null) {}

    /**
     * Attempts to determine the capabilities of the user's browser, by looking up the browser's information in the browscap.ini  file.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $user_agent The User Agent to be analyzed. By default, the value of HTTP User-Agent header is used; however, you can alter this (i.e., look up another browser's info) by passing this parameter. You can bypass this parameter with a NULL value.
     * @param bool $return_array If set to TRUE, this function will return an array instead of an object .
     * @return \Pchp\Core\PhpValue The information is returned in an object or an array which will contain various data elements representing, for instance, the browser's major and minor version numbers and ID string; TRUE/FALSE  values for features such as frames, JavaScript, and cookies; and so forth. The cookies value simply means that the browser itself is capable of accepting cookies and does not mean the user has enabled the browser to accept cookies or not. The only way to test if cookies are accepted is to set one with setcookie(), reload, and check for the value.
     */
    public static function get_browser($ctx, $user_agent = null, $return_array = null) {}

    /**
     * Fetches all the headers sent by the server in response to an HTTP request.
     * @param string $url The target URL.
     * @param int $format If the optional  parameter is set to non-zero, () parses the response and sets the array's keys.
     * @param \Pchp\Core\PhpResource $context A valid context resource created with ().
     * @return \Pchp\Core\PhpArray
     */
    public static function get_headers($url, $format = null, $context = null) {}

    /**
     * Fetch all HTTP request headers.
     * @param \Pchp\Core\Context $ctx
     * @return \Pchp\Core\PhpArray An associative array of all the HTTP headers in the current request, or FALSE on failure.
     */
    public static function apache_request_headers($ctx) {}

    /**
     * Fetch all HTTP request headers.
     * @param \Pchp\Core\Context $ctx
     * @return \Pchp\Core\PhpArray An associative array of all the HTTP headers in the current request, or FALSE on failure.
     */
    public static function getallheaders($ctx) {}

    /**
     * Decode URL-encoded strings
     * @param string $str The URL string (e.g. "hello%20from%20foo%40bar").
     * @return string Decoded string (e.g. "hello from foo@bar")
     */
    public static function rawurldecode($str) {}

    /**
     * Encodes a URL string keeping spaces in it. Spaces are encoded as '%20'.
     * @param string $str The string to be encoded.
     * @return string The encoded string.
     */
    public static function rawurlencode($str) {}

    /**
     * Decodes a URL string.
     * @param \Pchp\Core\Context $ctx
     * @param string $str
     * @return string
     */
    public static function urldecode($ctx, $str) {}

    /**
     * Encodes a URL string. Spaces are encoded as '+'.
     * @param \Pchp\Core\Context $ctx
     * @param string $str
     * @return string
     */
    public static function urlencode($ctx, $str) {}

    /**
     * Tells whether the file was uploaded via HTTP POST.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $path
     * @return bool
     */
    public static function is_uploaded_file($ctx, $path) {}

    /**
     * Moves an uploaded file to a new location.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $path Temporary path of the uploaded file.
     * @param string $destination Destination.
     * @return bool Value indicating the move succeeded.
     */
    public static function move_uploaded_file($ctx, $path, $destination) {}

    /**
     * Convert domain name to IDNA ASCII form.
     * @param string $domain
     * @param int $options
     * @param int $variant
     * @return string
     */
    public static function idn_to_ascii($domain, $options = null, $variant = null) {}

    /**
     * Convert domain name from IDNA ASCII to Unicode
     * @param string $domain
     * @param int $options
     * @param int $variant
     * @return string
     */
    public static function idn_to_utf8($domain, $options = null, $variant = null) {}

    /**
     * Sets the request time-out in seconds (configuration option "max_execution_time"). No value is returned.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param int $seconds The time-out setting for request.
     * @return bool
     */
    public static function set_time_limit($ctx, $seconds) {}

    /**
     * Get a value of a configuration option "ignore_user_abort".
     * @param \Pchp\Core\Context $ctx
     * @return bool The current value of the option.
     */
    public static function ignore_user_abort($ctx) {}

    /**
     * Returns connection status bitfield.
     * @param \Pchp\Core\Context $ctx
     * @return int
     */
    public static function connection_status($ctx) {}

    /**
     * Check whether client disconnected.
     * @param \Pchp\Core\Context $ctx
     * @return int
     */
    public static function connection_aborted($ctx) {}

}
