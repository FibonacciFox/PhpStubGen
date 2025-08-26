<?php
declare(strict_types=1);

namespace Pchp\Library\Streams;

/**
 * Stub generated from .NET type Pchp.Library.Streams.DeflateFilter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Filter for deflate algorithm without any header or trailer. Filter mode is not currently supported.
 */
class DeflateFilter extends \Pchp\Library\Streams\ZlibFilter
{
    /**
     * @param \Pchp\Core\IEncodingProvider $enc
     * @param \Pchp\Library\Streams\TextElement $input
     * @param bool $closing
     * @return \Pchp\Library\Streams\TextElement
     */
    public function Filter($enc, $input, $closing) {}

}
