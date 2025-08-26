<?php
declare(strict_types=1);

namespace Microsoft\Extensions\ObjectPool;

/**
 * Stub generated from .NET type Microsoft.Extensions.ObjectPool.StringBuilderPooledObjectPolicy
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class StringBuilderPooledObjectPolicy
{
    /**
     * @var int
     */
    public $InitialCapacity;

    /**
     * @var int
     */
    public $MaximumRetainedCapacity;

    /**
     * @return \System\Text\StringBuilder
     */
    public function Create() {}

    /**
     * @param \System\Text\StringBuilder $obj
     * @return bool
     */
    public function Return($obj) {}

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
