<?php
declare(strict_types=1);

namespace Mono\Unix\Native;

/**
 * Stub generated from .NET type Mono.Unix.Native.Stat
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class Stat extends \System\ValueType
{
    /**
     * @var \Mono\Unix\Native\Timespec
     */
    public $st_atim;

    /**
     * @var \Mono\Unix\Native\Timespec
     */
    public $st_mtim;

    /**
     * @var \Mono\Unix\Native\Timespec
     */
    public $st_ctim;

    /**
     * @method bool Equals(\Mono\Unix\Native\Stat $value)
     */
    /**
     * @return int
     */
    public function GetHashCode() {}

    /**
     * @param \System\Object $obj
     * @return bool
     */
    public function Equals($obj) {}

}
