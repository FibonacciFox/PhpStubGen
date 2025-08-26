<?php
declare(strict_types=1);

namespace Pchp\Library;

/**
 * Stub generated from .NET type Pchp.Library.PhpHash.HashPhpResource.CRC32B
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class CRC32B extends \Pchp\Library\PhpHash\HashPhpResource
{
    /**
     * @var int
     */
    public $BlockSize;

    /**
     * @return \Pchp\Library\PhpHash\HashPhpResource
     */
    public function Clone() {}

    /**
     * @return void
     */
    public function Init() {}

    /**
     * @return array
     */
    public function Final() {}

    /**
     * @param array $data
     * @return int
     */
    public static function ComputeCRC32($data) {}

}
