<?php
declare(strict_types=1);

namespace ComponentAce\Compression\Libs\zlib;

/**
 * Stub generated from .NET type ComponentAce.Compression.Libs.zlib.ZStream
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class ZStream
{
    /**
     * @method int inflateInit(int $w)
     * @method int deflateInit(int $level, int $bits)
     */
    /**
     * @return int
     */
    public function inflateInit() {}

    /**
     * @param int $f
     * @return int
     */
    public function inflate($f) {}

    /**
     * @return int
     */
    public function inflateEnd() {}

    /**
     * @return int
     */
    public function inflateSync() {}

    /**
     * @param array $dictionary
     * @param int $dictLength
     * @return int
     */
    public function inflateSetDictionary($dictionary, $dictLength) {}

    /**
     * @param int $level
     * @return int
     */
    public function deflateInit($level) {}

    /**
     * @param int $flush
     * @return int
     */
    public function deflate($flush) {}

    /**
     * @return int
     */
    public function deflateEnd() {}

    /**
     * @param int $level
     * @param int $strategy
     * @return int
     */
    public function deflateParams($level, $strategy) {}

    /**
     * @param array $dictionary
     * @param int $dictLength
     * @return int
     */
    public function deflateSetDictionary($dictionary, $dictLength) {}

    /**
     * @return void
     */
    public function free() {}

}
