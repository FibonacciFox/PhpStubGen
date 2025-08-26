<?php
declare(strict_types=1);

namespace System\Data\Common;

/**
 * Stub generated from .NET type System.Data.Common.RowUpdatingEventArgs
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class RowUpdatingEventArgs extends \System\EventArgs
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
     * @var \System\Data\DataRow
     */
    public $Row;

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

}
