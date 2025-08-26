<?php
declare(strict_types=1);

namespace System\Data\Common;

/**
 * Stub generated from .NET type System.Data.Common.DbBatchCommand
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class DbBatchCommand
{
    /**
     * @var string
     */
    public $CommandText;

    /**
     * @var \System\Data\CommandType
     */
    public $CommandType;

    /**
     * @var int
     */
    public $RecordsAffected;

    /**
     * @var \System\Data\Common\DbParameterCollection
     */
    public $Parameters;

    /**
     * @var bool
     */
    public $CanCreateParameter;

    /**
     * @return \System\Data\Common\DbParameter
     */
    public function CreateParameter() {}

}
