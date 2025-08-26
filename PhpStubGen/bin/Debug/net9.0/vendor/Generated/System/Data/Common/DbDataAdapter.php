<?php
declare(strict_types=1);

namespace System\Data\Common;

/**
 * Stub generated from .NET type System.Data.Common.DbDataAdapter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class DbDataAdapter extends \System\Data\Common\DataAdapter implements \System\Data\IDbDataAdapter, \System\ICloneable
{
    /**
     * @var \System\Data\Common\DbCommand
     */
    public $DeleteCommand;

    /**
     * @var \System\Data\Common\DbCommand
     */
    public $InsertCommand;

    /**
     * @var \System\Data\Common\DbCommand
     */
    public $SelectCommand;

    /**
     * @var int
     */
    public $UpdateBatchSize;

    /**
     * @var \System\Data\Common\DbCommand
     */
    public $UpdateCommand;

    /**
     * @method array FillSchema(\System\Data\DataSet $dataSet, \System\Data\SchemaType $schemaType)
     * @method array FillSchema(\System\Data\DataSet $dataSet, \System\Data\SchemaType $schemaType, string $srcTable)
     * @method int Fill(\System\Data\DataSet $dataSet, string $srcTable)
     * @method int Fill(\System\Data\DataSet $dataSet, int $startRecord, int $maxRecords, string $srcTable)
     * @method int Fill(\System\Data\DataTable $dataTable)
     * @method int Fill(int $startRecord, int $maxRecords, array $dataTables)
     * @method int Update(array $dataRows)
     * @method int Update(\System\Data\DataTable $dataTable)
     * @method int Update(\System\Data\DataSet $dataSet, string $srcTable)
     */
    /**
     * @param \System\Data\DataTable $dataTable
     * @param \System\Data\SchemaType $schemaType
     * @return \System\Data\DataTable
     */
    public function FillSchema($dataTable, $schemaType) {}

    /**
     * @param \System\Data\DataSet $dataSet
     * @return int
     */
    public function Fill($dataSet) {}

    /**
     * @return array
     */
    public function GetFillParameters() {}

    /**
     * @param \System\Data\DataSet $dataSet
     * @return int
     */
    public function Update($dataSet) {}

    /**
     * @return \System\Data\IDbCommand
     */
    public function get_SelectCommand() {}

    /**
     * @param \System\Data\IDbCommand $value
     * @return void
     */
    public function set_SelectCommand($value) {}

    /**
     * @return \System\Data\IDbCommand
     */
    public function get_InsertCommand() {}

    /**
     * @param \System\Data\IDbCommand $value
     * @return void
     */
    public function set_InsertCommand($value) {}

    /**
     * @return \System\Data\IDbCommand
     */
    public function get_UpdateCommand() {}

    /**
     * @param \System\Data\IDbCommand $value
     * @return void
     */
    public function set_UpdateCommand($value) {}

    /**
     * @return \System\Data\IDbCommand
     */
    public function get_DeleteCommand() {}

    /**
     * @param \System\Data\IDbCommand $value
     * @return void
     */
    public function set_DeleteCommand($value) {}

    /**
     * @return \System\Object
     */
    public function Clone() {}

}
