<?php
declare(strict_types=1);

namespace Pchp\Library\Streams;

/**
 * Stub generated from .NET type Pchp.Library.Streams.PhpFilters
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Gives access to the stream filter chains.
 */
abstract class PhpFilters
{
    /**
     * Adds filtername to the list of filters attached to stream.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param \Pchp\Core\PhpResource $stream The target stream.
     * @param string $filter The filter name.
     * @param \Pchp\Library\Streams\FilterChainOptions $read_write Combination of the  flags.
     * @param \Pchp\Core\PhpValue $parameters Additional parameters for a user filter.
     * @return \Pchp\Core\PhpResource
     */
    public static function stream_filter_append($ctx, $stream, $filter, $read_write = null, $parameters = null) {}

    /**
     * Adds  to the list of filters attached to .
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param \Pchp\Core\PhpResource $stream The target stream.
     * @param string $filter The filter name.
     * @param \Pchp\Library\Streams\FilterChainOptions $read_write Combination of the  flags.
     * @param \Pchp\Core\PhpValue $parameters Additional parameters for a user filter.
     * @return \Pchp\Core\PhpResource
     */
    public static function stream_filter_prepend($ctx, $stream, $filter, $read_write = null, $parameters = null) {}

    /**
     * Removes a stream filter previously added to a stream with stream_filter_prepend() or stream_filter_append(). Any data remaining in the filter's internal buffer will be flushed through to the next filter before removing it.
     * @param \Pchp\Core\PhpResource $stream_filter
     * @return bool
     */
    public static function stream_filter_remove($stream_filter) {}

    /**
     * Registers a user stream filter.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $filter The name of the filter (may contain wildcards).
     * @param string $classname The PHP user class (derived from php_user_filter) implementing the filter.
     * @return bool true if the filter was succesfully added, false if the filter of such name already exists.
     */
    public static function stream_filter_register($ctx, $filter, $classname) {}

    /**
     * Retrieves the list of registered filters.
     * @param \Pchp\Core\Context $ctx
     * @return \Pchp\Core\PhpArray A  containing the names of available filters. Cannot be null.
     */
    public static function stream_get_filters($ctx) {}

    /**
     * Append bucket to brigade.
     * @param \Pchp\Library\Streams\UserFilterBucketBrigade $brigade
     * @param \Pchp\Library\Streams\UserFilterBucket $bucket
     * @return void
     */
    public static function stream_bucket_append($brigade, $bucket) {}

    /**
     * Return a bucket object from the brigade for operating on.
     * @param \Pchp\Library\Streams\UserFilterBucketBrigade $brigade
     * @return \Pchp\Library\Streams\UserFilterBucket Object or NULL.
     */
    public static function stream_bucket_make_writeable($brigade) {}

    /**
     * Create a new bucket for use on the current stream.
     * @param \Pchp\Core\PhpResource $stream
     * @param \Pchp\Core\PhpString $buffer
     * @return \Pchp\Library\Streams\UserFilterBucket
     */
    public static function stream_bucket_new($stream, $buffer) {}

    /**
     * Prepend bucket to brigade.
     * @param \Pchp\Library\Streams\UserFilterBucketBrigade $brigade
     * @param \Pchp\Library\Streams\UserFilterBucket $bucket
     * @return void
     */
    public static function stream_bucket_prepend($brigade, $bucket) {}

}
