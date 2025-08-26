<?php
declare(strict_types=1);

namespace System\Diagnostics;

/**
 * Stub generated from .NET type System.Diagnostics.TagList
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class TagList extends \System\ValueType
{
    /**
     * @var int
     */
    public $Count;

    /**
     * @var bool
     */
    public $IsReadOnly;

    /**
     * @param string $key
     * @param \System\Object $value
     * @return void
     */
    public function Add($key, $value) {}

    /**
     * @param array $array
     * @param int $arrayIndex
     * @return void
     */
    public function CopyTo($array, $arrayIndex) {}

    /**
     * @param int $index
     * @return void
     */
    public function RemoveAt($index) {}

    /**
     * @return void
     */
    public function Clear() {}

}
