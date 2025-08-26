<?php
declare(strict_types=1);

namespace Pchp\Library\Streams;

/**
 * Stub generated from .NET type Pchp.Library.Streams.PhpFilter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Base class for PHP stream filters.
 */
abstract class PhpFilter implements \Pchp\Library\Streams\IFilter
{
    /**
     * @var string
     * The filter name, same as the name used for creating the filter (see GetFilter).
     */
    public $filtername;

    /**
     * @var \Pchp\Core\PhpValue
     * An additional mixed parameter passed at stream_filter_append/prepend.
     */
    public $params;

    /**
     * Processes the  (either of type  or []) data and returns the filtered data in one of the formats above or null.
     * @param \Pchp\Core\IEncodingProvider $enc
     * @param \Pchp\Library\Streams\TextElement $input
     * @param bool $closing
     * @return \Pchp\Library\Streams\TextElement
     */
    public function Filter($enc, $input, $closing) {}

    /**
     * Called when the filter is attached to a stream.
     * @return void
     */
    public function OnCreate() {}

    /**
     * Called when the containig stream is being closed.
     * @return void
     */
    public function OnClose() {}

    /**
     * Register a built-in stream filter factory.
     * @param \Pchp\Library\Streams\IFilterFactory $factory The filter factory. Must not be null.
     * @return void
     */
    public static function AddFilterFactory($factory) {}

}
