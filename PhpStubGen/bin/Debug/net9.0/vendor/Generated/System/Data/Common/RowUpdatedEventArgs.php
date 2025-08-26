<?php
declare(strict_types=1);

namespace System\Data\Common;

/**
 * Stub generated from .NET type System.Data.Common.RowUpdatedEventArgs
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class RowUpdatedEventArgs extends \System\EventArgs
{
    /**
     * @var \System\Data\IDbCommand
     */
    public $Command;

    /**
     * @var \System\Exception
     */
    public $Errors;

    /**
     * @var int
     */
    public $RecordsAffected;

    /**
     * @var \System\Data\DataRow
     */
    public $Row;

    /**
     * @var int
     */
    public $RowCount;

    /**
     * @var \System\Data\StatementType
     */
    public $StatementType;

    /**
     * @var \System\Data\UpdateStatus
     */
    public $Status;

    /**
     * @var \System\Data\Common\DataTableMapping
     */
    public $TableMapping;

    /**
     * @method void CopyToRows(array $array, int $arrayIndex)
     */
    /**
     * @param array $array
     * @return void
     */
    public function CopyToRows($array) {}

}
