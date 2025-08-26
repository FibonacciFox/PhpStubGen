<?php
declare(strict_types=1);

namespace Pchp\Library\Streams;

/**
 * Stub generated from .NET type Pchp.Library.Streams.php_user_filter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * User filter base class, the derived classes to be used by .
 */
class php_user_filter extends \Pchp\Library\Streams\PhpFilter
{
    /**
     * Called when applying the filter.
     * @param \Pchp\Core\PhpResource $in
     * @param \Pchp\Core\PhpResource $out
     * @param \Pchp\Core\PhpAlias $consumed
     * @param bool $closing
     * @return int
     */
    public function filter($in, $out, $consumed, $closing) {}

    /**
     * Called when creating the filter.
     * @return bool
     */
    public function onCreate() {}

    /**
     * Called when closing the filter.
     * @return void
     */
    public function onClose() {}

    /**
     * @param \Pchp\Core\IEncodingProvider $enc
     * @param \Pchp\Library\Streams\TextElement $input
     * @param bool $closing
     * @return \Pchp\Library\Streams\TextElement
     */
    public function Filter($enc, $input, $closing) {}

}
