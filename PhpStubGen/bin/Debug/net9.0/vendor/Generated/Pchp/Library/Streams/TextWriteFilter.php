<?php
declare(strict_types=1);

namespace Pchp\Library\Streams;

/**
 * Stub generated from .NET type Pchp.Library.Streams.TextWriteFilter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Stream Filter used to convert \n to \r\n when writing to a text file.
 */
class TextWriteFilter implements \Pchp\Library\Streams\IFilter
{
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

}
