<?php
declare(strict_types=1);

namespace System\Data;

/**
 * Stub generated from .NET type System.Data.IDataReader
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IDataReader extends \System\IDisposable, \System\Data\IDataRecord
{
    /**
     * @property int $Depth
     * @property bool $IsClosed
     * @property int $RecordsAffected
     */
    /**
     * @return void
     */
    public function Close();

    /**
     * @return \System\Data\DataTable
     */
    public function GetSchemaTable();

    /**
     * @return bool
     */
    public function NextResult();

    /**
     * @return bool
     */
    public function Read();

}
