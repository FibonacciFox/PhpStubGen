<?php
declare(strict_types=1);

namespace Pchp\Library\Streams;

/**
 * Stub generated from .NET type Pchp.Library.Streams.PhpWrappers
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Class containing implementations of PHP functions accessing the s.
 */
abstract class PhpWrappers
{
    /**
     * Registers a user-wrapper specified by the name of a defining user-class.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $protocol The schema to be associated with the given wrapper.
     * @param string $classname Name of the user class implementing the wrapper functions.
     * @param \Pchp\Library\Streams\PhpWrappers\StreamWrapperRegisterFlags $flags Should be set to STREAM_IS_URL if protocol is a URL protocol. Default is 0, local stream.
     * @return bool False in case of failure (ex. schema already occupied).
     */
    public static function stream_wrapper_register($ctx, $protocol, $classname, $flags = null) {}

    /**
     * Registers a user-wrapper specified by the name of a defining user-class.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $protocol The schema to be associated with the given wrapper.
     * @param string $userWrapperName Name of the user class implementing the wrapper functions.
     * @param \Pchp\Library\Streams\PhpWrappers\StreamWrapperRegisterFlags $flags Should be set to STREAM_IS_URL if protocol is a URL protocol. Default is 0, local stream.
     * @return bool False in case of failure (ex. schema already occupied).
     */
    public static function stream_register_wrapper($ctx, $protocol, $userWrapperName, $flags = null) {}

    /**
     * Retrieve list of registered streams (only the names)
     * @param \Pchp\Core\Context $ctx
     * @return \Pchp\Core\PhpArray
     */
    public static function stream_get_wrappers($ctx) {}

}
