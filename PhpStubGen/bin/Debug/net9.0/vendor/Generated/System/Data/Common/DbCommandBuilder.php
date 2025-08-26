<?php
declare(strict_types=1);

namespace System\Data\Common;

/**
 * Stub generated from .NET type System.Data.Common.DbCommandBuilder
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class DbCommandBuilder extends \System\ComponentModel\Component
{
    /**
     * @var \System\Data\ConflictOption
     */
    public $ConflictOption;

    /**
     * @var \System\Data\Common\CatalogLocation
     */
    public $CatalogLocation;

    /**
     * @var string
     */
    public $CatalogSeparator;

    /**
     * @var \System\Data\Common\DbDataAdapter
     */
    public $DataAdapter;

    /**
     * @var string
     */
    public $QuotePrefix;

    /**
     * @var string
     */
    public $QuoteSuffix;

    /**
     * @var string
     */
    public $SchemaSeparator;

    /**
     * @var bool
     */
    public $SetAllValues;

    /**
     * @method \System\Data\Common\DbCommand GetInsertCommand(bool $useColumnsForParameterNames)
     * @method \System\Data\Common\DbCommand GetUpdateCommand(bool $useColumnsForParameterNames)
     * @method \System\Data\Common\DbCommand GetDeleteCommand(bool $useColumnsForParameterNames)
     */
    /**
     * @return \System\Data\Common\DbCommand
     */
    public function GetInsertCommand() {}

    /**
     * @return \System\Data\Common\DbCommand
     */
    public function GetUpdateCommand() {}

    /**
     * @return \System\Data\Common\DbCommand
     */
    public function GetDeleteCommand() {}

    /**
     * @param string $unquotedIdentifier
     * @return string
     */
    public function QuoteIdentifier($unquotedIdentifier) {}

    /**
     * @return void
     */
    public function RefreshSchema() {}

    /**
     * @param string $quotedIdentifier
     * @return string
     */
    public function UnquoteIdentifier($quotedIdentifier) {}

}
