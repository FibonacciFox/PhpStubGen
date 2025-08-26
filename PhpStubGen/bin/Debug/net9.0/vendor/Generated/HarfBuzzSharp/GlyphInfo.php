<?php
declare(strict_types=1);

namespace HarfBuzzSharp;

/**
 * Stub generated from .NET type HarfBuzzSharp.GlyphInfo
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class GlyphInfo extends \System\ValueType
{
    /**
     * @var \HarfBuzzSharp\GlyphFlags
     */
    public $GlyphFlags;

    /**
     * @var int
     */
    public $Codepoint;

    /**
     * @var int
     */
    public $Mask;

    /**
     * @var int
     */
    public $Cluster;

    /**
     * @method bool Equals(\System\Object $obj)
     */
    /**
     * @param \HarfBuzzSharp\GlyphInfo $obj
     * @return bool
     */
    public function Equals($obj) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

}
