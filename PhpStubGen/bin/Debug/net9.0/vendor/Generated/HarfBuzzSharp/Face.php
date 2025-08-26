<?php
declare(strict_types=1);

namespace HarfBuzzSharp;

/**
 * Stub generated from .NET type HarfBuzzSharp.Face
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class Face extends \HarfBuzzSharp\NativeObject
{
    /**
     * @var \HarfBuzzSharp\Face
     */
    public static $Empty;

    /**
     * @var int
     */
    public $Index;

    /**
     * @var int
     */
    public $UnitsPerEm;

    /**
     * @var int
     */
    public $GlyphCount;

    /**
     * @var array
     */
    public $Tables;

    /**
     * @var bool
     */
    public $IsImmutable;

    /**
     * @param \HarfBuzzSharp\Tag $table
     * @return \HarfBuzzSharp\Blob
     */
    public function ReferenceTable($table) {}

    /**
     * @return void
     */
    public function MakeImmutable() {}

}
