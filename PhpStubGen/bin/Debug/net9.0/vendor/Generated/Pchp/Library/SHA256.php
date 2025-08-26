<?php
declare(strict_types=1);

namespace Pchp\Library;

/**
 * Stub generated from .NET type Pchp.Library.PhpHash.HashPhpResource.SHA256
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class SHA256
{
    /**
     * @return void
     */
    public function Init() {}

    /**
     * @param \System\ReadOnlySpan $data
     * @return bool
     */
    public function Update($data) {}

    /**
     * @return array
     */
    public function Final() {}

    /**
     * @return \Pchp\Library\PhpHash\HashPhpResource
     */
    public function Clone() {}

    /**
     * Simply compute hash on existing HashPhpResource instance. No HMAC. The algorithm is reinitialized.
     * @param array $data
     * @return array
     */
    public function ComputeHash($data) {}

    /**
     * @return \System\Type
     */
    public function GetType() {}

    /**
     * @return string
     */
    public function ToString() {}

    /**
     * @param \System\Object $obj
     * @return bool
     */
    public function Equals($obj) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

}
