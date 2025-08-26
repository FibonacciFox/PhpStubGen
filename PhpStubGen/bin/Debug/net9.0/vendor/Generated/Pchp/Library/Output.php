<?php
declare(strict_types=1);

namespace Pchp\Library;

/**
 * Stub generated from .NET type Pchp.Library.Output
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * PHP output control functions implementation.
 */
abstract class Output
{
    /**
     * @method \Pchp\Core\PhpArray ob_get_status(\Pchp\Core\Context $ctx, bool $full)
     * @method void ob_implicit_flush(\Pchp\Core\Context $ctx, bool $doFlush)
     */
    /**
     * Generates output according to the specified formatting string.
     * @param \Pchp\Core\Context $ctx Current runtime context.
     * @param string $format The formatting string. See also the sprintf function ().
     * @param array $args Variables to format.
     * @return int Returns the length of the outputted string.
     */
    public static function printf($ctx, $format, $args) {}

    /**
     * Generates output according to the specified formatting string.
     * @param \Pchp\Core\Context $ctx Current runtime context.
     * @param string $format The formatting string.
     * @param \Pchp\Core\PhpArray $args Array of variables to format.
     * @return int Returns the length of the outputted string.
     */
    public static function vprintf($ctx, $format, $args) {}

    /**
     * Increases the level of buffering, enables output buffering if disabled and assignes the filtering callback to the new level of buffering.
     * @param \Pchp\Core\Context $ctx Current runtime context.
     * @param \Pchp\Core\IPhpCallable $filter The filtering callback. Ignores invalid callbacks.
     * @param int $chunkSize Not supported.
     * @param bool $erase Not supported.
     * @return bool Whether the filter is valid callback.
     */
    public static function ob_start($ctx, $filter = null, $chunkSize = null, $erase = null) {}

    /**
     * Discards the contents of the current level of buffering. No value is returned.
     * @param \Pchp\Core\Context $ctx
     * @return void
     */
    public static function ob_clean($ctx) {}

    /**
     * Discards the contents of the current level of buffering and decreases the level.
     * @param \Pchp\Core\Context $ctx
     * @return bool Whether the content was discarded and the level was decreased.
     */
    public static function ob_end_clean($ctx) {}

    /**
     * Flushes the contents of the current level of buffering and decreases the level.
     * @param \Pchp\Core\Context $ctx
     * @return bool Whether the content was discarded and the level was decreased.
     */
    public static function ob_end_flush($ctx) {}

    /**
     * Gets the contents of the current buffer and cleans it.
     * @param \Pchp\Core\Context $ctx
     * @return \Pchp\Core\PhpString The content of type  or  or false.
     */
    public static function ob_get_clean($ctx) {}

    /**
     * Gets the content of the current buffer.
     * @param \Pchp\Core\Context $ctx
     * @return \Pchp\Core\PhpString The content of type  or  or false.
     */
    public static function ob_get_contents($ctx) {}

    /**
     * Gets the content of the current buffer and decreases the level of buffering.
     * @param \Pchp\Core\Context $ctx
     * @return \Pchp\Core\PhpString The content of the buffer.
     */
    public static function ob_get_flush($ctx) {}

    /**
     * Retrieves the level of buffering.
     * @param \Pchp\Core\Context $ctx
     * @return int The level of buffering.
     */
    public static function ob_get_level($ctx) {}

    /**
     * Retrieves the length of the output buffer.
     * @param \Pchp\Core\Context $ctx
     * @return \Pchp\Core\PhpValue The length of the contents in the output buffer or false, if output buffering isn't active.
     */
    public static function ob_get_length($ctx) {}

    /**
     * Get the status of the current or all output buffers.
     * @param \Pchp\Core\Context $ctx
     * @return \Pchp\Core\PhpArray The array of name => value pairs containing information.
     */
    public static function ob_get_status($ctx) {}

    /**
     * Flush the output buffer of the HTTP server. Has no effect on data buffered in output buffers. No value is returned.
     * @param \Pchp\Core\Context $ctx
     * @return void
     */
    public static function flush($ctx) {}

    /**
     * Flushes data from the current level of buffering to the previous one or to the client if the current one is the first one. Applies the filter assigned to the current level (if any). No value is returned.
     * @param \Pchp\Core\Context $ctx
     * @return void
     */
    public static function ob_flush($ctx) {}

    /**
     * Switches implicit flushing on. No value is returned.
     * @param \Pchp\Core\Context $ctx
     * @return void
     */
    public static function ob_implicit_flush($ctx) {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @return \Pchp\Core\PhpArray
     */
    public static function ob_list_handlers($ctx) {}

}
