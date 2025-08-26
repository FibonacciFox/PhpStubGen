<?php
declare(strict_types=1);

namespace Pchp\Library\Streams;

/**
 * Stub generated from .NET type Pchp.Library.Streams.PhpContexts
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Class containing implementations of PHP functions accessing the s.
 */
abstract class PhpContexts
{
    /**
     * @method bool stream_context_set_option(\Pchp\Core\PhpResource $stream_or_context, string $wrapper, string $option, \Pchp\Core\PhpValue $data)
     */
    /**
     * Create a new stream context.
     * @param \Pchp\Core\PhpArray $options The 2-dimensional array in format "options[wrapper][option]".
     * @param \Pchp\Core\PhpArray $params Must be an associative array in the format $arr['parameter'] = $value, or null. Refers to context parameters.
     * @return \Pchp\Core\PhpResource
     */
    public static function stream_context_create($options = null, $params = null) {}

    /**
     * Retrieve options for a stream-wrapper or a context itself.
     * @param \Pchp\Core\PhpResource $stream_or_context The PhpResource of either PhpStream or StreamContext type.
     * @return \Pchp\Core\PhpArray The contained PhpArray of options.
     */
    public static function stream_context_get_options($stream_or_context) {}

    /**
     * Sets an option for a stream/wrapper/context.
     * @param \Pchp\Core\PhpResource $stream_or_context The PhpResource of either PhpStream or StreamContext type.
     * @param \Pchp\Core\PhpArray $options The options to set for .
     * @return bool True on success.
     */
    public static function stream_context_set_option($stream_or_context, $options) {}

    /**
     * Set parameters for a stream/wrapper/context.
     * @param \Pchp\Core\PhpResource $stream_or_context
     * @param \Pchp\Core\PhpArray $parameters
     * @return bool
     */
    public static function stream_context_set_params($stream_or_context, $parameters) {}

}
