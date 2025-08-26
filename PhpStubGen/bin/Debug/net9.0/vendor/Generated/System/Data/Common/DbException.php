<?php
declare(strict_types=1);

namespace System\Data\Common;

/**
 * Stub generated from .NET type System.Data.Common.DbException
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class DbException extends \System\Runtime\InteropServices\ExternalException
{
    /**
     * @var bool
     */
    public $IsTransient;

    /**
     * @var string
     */
    public $SqlState;

    /**
     * @var \System\Data\Common\DbBatchCommand
     */
    public $BatchCommand;

}
