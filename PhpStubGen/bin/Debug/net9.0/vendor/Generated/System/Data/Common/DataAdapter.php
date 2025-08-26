<?php
declare(strict_types=1);

namespace System\Data\Common;

/**
 * Stub generated from .NET type System.Data.Common.DataAdapter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class DataAdapter extends \System\ComponentModel\Component implements \System\Data\IDataAdapter
{
    /**
     * @var bool
     */
    public $AcceptChangesDuringFill;

    /**
     * @var bool
     */
    public $AcceptChangesDuringUpdate;

    /**
     * @var bool
     */
    public $ContinueUpdateOnError;

    /**
     * @var \System\Data\LoadOption
     */
    public $FillLoadOption;

    /**
     * @var \System\Data\MissingMappingAction
     */
    public $MissingMappingAction;

    /**
     * @var \System\Data\MissingSchemaAction
     */
    public $MissingSchemaAction;

    /**
     * @var bool
     */
    public $ReturnProviderSpecificTypes;

    /**
     * @var \System\Data\Common\DataTableMappingCollection
     */
    public $TableMappings;

    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->FillError->add(callable $callback);
     */
    public $FillError;

    /**
     * @return bool
     */
    public function ShouldSerializeAcceptChangesDuringFill() {}

    /**
     * @return void
     */
    public function ResetFillLoadOption() {}

    /**
     * @return bool
     */
    public function ShouldSerializeFillLoadOption() {}

    /**
     * @param \System\Data\DataSet $dataSet
     * @param \System\Data\SchemaType $schemaType
     * @return array
     */
    public function FillSchema($dataSet, $schemaType) {}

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
     * @return \System\Data\MissingMappingAction
     */
    public function get_MissingMappingAction() {}

    /**
     * @param \System\Data\MissingMappingAction $value
     * @return void
     */
    public function set_MissingMappingAction($value) {}

    /**
     * @return \System\Data\MissingSchemaAction
     */
    public function get_MissingSchemaAction() {}

    /**
     * @param \System\Data\MissingSchemaAction $value
     * @return void
     */
    public function set_MissingSchemaAction($value) {}

    /**
     * @return \System\Data\ITableMappingCollection
     */
    public function get_TableMappings() {}

}
