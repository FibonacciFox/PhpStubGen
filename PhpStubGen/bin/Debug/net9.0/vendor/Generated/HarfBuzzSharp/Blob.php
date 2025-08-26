<?php
declare(strict_types=1);

namespace HarfBuzzSharp;

/**
 * Stub generated from .NET type HarfBuzzSharp.Blob
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class Blob extends \HarfBuzzSharp\NativeObject
{
    /**
     * @var \HarfBuzzSharp\Blob
     */
    public static $Empty;

    /**
     * @var int
     */
    public $Length;

    /**
     * @var int
     */
    public $FaceCount;

    /**
     * @var bool
     */
    public $IsImmutable;

    /**
     * @return void
     */
    public function MakeImmutable() {}

    /**
     * @return \System\IO\Stream
     */
    public function AsStream() {}

    /**
     * @param string $fileName
     * @return \HarfBuzzSharp\Blob
     */
    public static function FromFile($fileName) {}

    /**
     * @param \System\IO\Stream $stream
     * @return \HarfBuzzSharp\Blob
     */
    public static function FromStream($stream) {}

}
