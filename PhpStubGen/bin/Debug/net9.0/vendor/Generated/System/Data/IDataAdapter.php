<?php
declare(strict_types=1);

namespace System\Data;

/**
 * Stub generated from .NET type System.Data.IDataAdapter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IDataAdapter
{
    /**
     * @property \System\Data\MissingMappingAction $MissingMappingAction
     * @property \System\Data\MissingSchemaAction $MissingSchemaAction
     * @property \System\Data\ITableMappingCollection $TableMappings
     */
    /**
     * @param \System\Data\DataSet $dataSet
     * @param \System\Data\SchemaType $schemaType
     * @return array
     */
    public function FillSchema($dataSet, $schemaType);

    /**
     * @param \System\Data\DataSet $dataSet
     * @return int
     */
    public function Fill($dataSet);

    /**
     * @return array
     */
    public function GetFillParameters();

    /**
     * @param \System\Data\DataSet $dataSet
     * @return int
     */
    public function Update($dataSet);

}
