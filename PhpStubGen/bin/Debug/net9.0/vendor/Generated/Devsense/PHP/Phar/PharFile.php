<?php
declare(strict_types=1);

namespace Devsense\PHP\Phar;

/**
 * Stub generated from .NET type Devsense.PHP.Phar.PharFile
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class PharFile
{
    /**
     * @var string
     */
    public $FileName;

    /**
     * @var string
     */
    public $StubCode;

    /**
     * @var \Devsense\PHP\Phar\Manifest
     */
    public $Manifest;

    /**
     * @method \Devsense\PHP\Phar\PharFile OpenPharFile(\System\IO\Stream $stream, string $filename)
     */
    /**
     * @param string $filename
     * @return \Devsense\PHP\Phar\PharFile
     */
    public static function OpenPharFile($filename) {}

}
