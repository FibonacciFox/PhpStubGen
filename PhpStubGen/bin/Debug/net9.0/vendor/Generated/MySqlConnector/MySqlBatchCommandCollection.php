<?php
declare(strict_types=1);

namespace MySqlConnector;

/**
 * Stub generated from .NET type MySqlConnector.MySqlBatchCommandCollection
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class MySqlBatchCommandCollection extends \System\Data\Common\DbBatchCommandCollection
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
     * @param \System\Data\Common\DbBatchCommand $item
     * @return bool
     */
    public function Remove($item) {}

    /**
     * @param int $index
     * @return void
     */
    public function RemoveAt($index) {}

}
