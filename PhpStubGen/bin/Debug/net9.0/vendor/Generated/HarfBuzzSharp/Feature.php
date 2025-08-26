<?php
declare(strict_types=1);

namespace HarfBuzzSharp;

/**
 * Stub generated from .NET type HarfBuzzSharp.Feature
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class Feature extends \System\ValueType
{
    /**
     * @var \HarfBuzzSharp\Tag
     */
    public $Tag;

    /**
     * @var int
     */
    public $Value;

    /**
     * @var int
     */
    public $Start;

    /**
     * @var int
     */
    public $End;

    /**
     * @method bool Equals(\System\Object $obj)
     */
    /**
     * @return string
     */
    public function ToString() {}

    /**
     * @param string $s
     * @return \HarfBuzzSharp\Feature
     */
    public static function Parse($s) {}

    /**
     * @param \HarfBuzzSharp\Feature $obj
     * @return bool
     */
    public function Equals($obj) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

}
