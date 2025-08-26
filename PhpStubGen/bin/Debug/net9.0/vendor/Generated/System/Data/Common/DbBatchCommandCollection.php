<?php
declare(strict_types=1);

namespace System\Data\Common;

/**
 * Stub generated from .NET type System.Data.Common.DbBatchCommandCollection
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class DbBatchCommandCollection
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
     * @param \System\Data\Common\DbBatchCommand $item
     * @return void
     */
    public function Add($item) {}

    /**
     * @return void
     */
    public function Clear() {}

    /**
     * @param \System\Data\Common\DbBatchCommand $item
     * @return bool
     */
    public function Contains($item) {}

    /**
     * @param array $array
     * @param int $arrayIndex
     * @return void
     */
    public function CopyTo($array, $arrayIndex) {}

    /**
     * @param \System\Data\Common\DbBatchCommand $item
     * @return bool
     */
    public function Remove($item) {}

    /**
     * @param \System\Data\Common\DbBatchCommand $item
     * @return int
     */
    public function IndexOf($item) {}

    /**
     * @param int $index
     * @param \System\Data\Common\DbBatchCommand $item
     * @return void
     */
    public function Insert($index, $item) {}

    /**
     * @param int $index
     * @return void
     */
    public function RemoveAt($index) {}

}
