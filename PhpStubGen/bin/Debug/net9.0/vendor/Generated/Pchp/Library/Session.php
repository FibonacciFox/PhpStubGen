<?php
declare(strict_types=1);

namespace Pchp\Library;

/**
 * Stub generated from .NET type Pchp.Library.Session
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class Session
{
    /**
     * @method bool session_set_cookie_params(\Pchp\Core\Context $ctx, int $lifetime)
     * @method bool session_set_cookie_params(\Pchp\Core\Context $ctx, int $lifetime, string $path)
     * @method bool session_set_cookie_params(\Pchp\Core\Context $ctx, int $lifetime, string $path, string $domain)
     * @method bool session_set_cookie_params(\Pchp\Core\Context $ctx, int $lifetime, string $path, string $domain, bool $secure, bool $httponly)
     * @method bool session_set_save_handler(\Pchp\Core\Context $ctx, \Pchp\Core\IPhpCallable $open, \Pchp\Core\IPhpCallable $close, \Pchp\Core\IPhpCallable $read, \Pchp\Core\IPhpCallable $write, \Pchp\Core\IPhpCallable $destroy, \Pchp\Core\IPhpCallable $gc, \Pchp\Core\IPhpCallable $create_sid, \Pchp\Core\IPhpCallable $validate_sid, \Pchp\Core\IPhpCallable $update_timestamp)
     */
    /**
     * Discard session array changes and finish session
     * @param \Pchp\Core\Context $ctx
     * @return void
     */
    public static function session_abort($ctx) {}

    /**
     * Return current cache expire
     * @return void
     */
    public static function session_cache_expire() {}

    /**
     * Get and/or set the current cache limiter
     * @param \Pchp\Core\Context $ctx
     * @param string $cache_limiter
     * @return string
     */
    public static function session_cache_limiter($ctx, $cache_limiter = null) {}

    /**
     * Alias of session_write_close
     * @param \Pchp\Core\Context $ctx
     * @return void
     */
    public static function session_commit($ctx) {}

    /**
     * Create new session id
     * @param string $prefix
     * @return string
     */
    public static function session_create_id($prefix = null) {}

    /**
     * Decodes session data from a session encoded string
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\PhpString $data
     * @return bool
     */
    public static function session_decode($ctx, $data) {}

    /**
     * Destroys all data registered to a session
     * @param \Pchp\Core\Context $ctx
     * @return void
     */
    public static function session_destroy($ctx) {}

    /**
     * Encodes the current session data as a session encoded string
     * @param \Pchp\Core\Context $ctx
     * @return \Pchp\Core\PhpString
     */
    public static function session_encode($ctx) {}

    /**
     * Perform session data garbage collection
     * @return int
     */
    public static function session_gc() {}

    /**
     * Get and/or set the current session id
     * @param \Pchp\Core\Context $ctx
     * @param string $newid
     * @return string
     */
    public static function session_id($ctx, $newid = null) {}

    /**
     * Get and/or set the current session module
     * @param \Pchp\Core\Context $ctx
     * @param string $newmodule
     * @return string
     */
    public static function session_module_name($ctx, $newmodule = null) {}

    /**
     * Get and/or set the current session name
     * @param \Pchp\Core\Context $ctx
     * @param string $newName
     * @return string
     */
    public static function session_name($ctx, $newName = null) {}

    /**
     * Update the current session id with a newly generated one
     * @return void
     */
    public static function session_regenerate_id() {}

    /**
     * Session shutdown function, registers  as a shutdown function.
     * @param \Pchp\Core\Context $ctx
     * @return void
     */
    public static function session_register_shutdown($ctx) {}

    /**
     * Re-initialize session array with original values
     * @param \Pchp\Core\Context $ctx
     * @return void
     */
    public static function session_reset($ctx) {}

    /**
     * Get and/or set the current session save path
     * @return void
     */
    public static function session_save_path() {}

    /**
     * Set the session cookie parameters
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param \Pchp\Core\PhpArray $options lifetime, path, domain, secure, httponly, samesite
     * @return bool
     */
    public static function session_set_cookie_params($ctx, $options) {}

    /**
     * Get the session cookie parameters
     * @param \Pchp\Core\Context $ctx
     * @return \Pchp\Core\PhpArray
     */
    public static function session_get_cookie_params($ctx) {}

    /**
     * Sets user-level session storage functions
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Library\SessionHandlerInterface $sessionhandler
     * @param bool $register_shutdown
     * @return void
     */
    public static function session_set_save_handler($ctx, $sessionhandler, $register_shutdown = null) {}

    /**
     * Start new or resume existing session
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param \Pchp\Core\PhpArray $options If provided, this is an associative array of options that will override the currently set session configuration directives. The keys should not include the "session" prefix.  In addition to the normal set of configuration directives, a read_and_close option may also be provided. If set to TRUE, this will result in the session being closed immediately after being read, thereby avoiding unnecessary locking if the session data won't be changed.
     * @return bool Whether succeeded.
     */
    public static function session_start($ctx, $options = null) {}

    /**
     * Returns the current session status
     * @param \Pchp\Core\Context $ctx
     * @return int
     */
    public static function session_status($ctx) {}

    /**
     * Free all session variables
     * @param \Pchp\Core\Context $ctx
     * @return bool
     */
    public static function session_unset($ctx) {}

    /**
     * Write session data and end session
     * @param \Pchp\Core\Context $ctx
     * @return void
     */
    public static function session_write_close($ctx) {}

}
