<?php
declare(strict_types=1);

namespace System\Data\Common;

/**
 * Stub generated from .NET type System.Data.Common.DbParameter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class DbParameter extends \System\MarshalByRefObject implements \System\Data\IDbDataParameter
{
    /**
     * @var \System\Data\DbType
     */
    public $DbType;

    /**
     * @var \System\Data\ParameterDirection
     */
    public $Direction;

    /**
     * @var bool
     */
    public $IsNullable;

    /**
     * @var string
     */
    public $ParameterName;

    /**
     * @var int
     */
    public $Precision;

    /**
     * @var int
     */
    public $Scale;

    /**
     * @var int
     */
    public $Size;

    /**
     * @var string
     */
    public $SourceColumn;

    /**
     * @var bool
     */
    public $SourceColumnNullMapping;

    /**
     * @var \System\Data\DataRowVersion
     */
    public $SourceVersion;

    /**
     * @var \System\Object
     */
    public $Value;

    /**
     * @return void
     */
    public function ResetDbType() {}

    /**
     * @return int
     */
    public function get_Precision() {}

    /**
     * @param int $value
     * @return void
     */
    public function set_Precision($value) {}

    /**
     * @return int
     */
    public function get_Scale() {}

    /**
     * @param int $value
     * @return void
     */
    public function set_Scale($value) {}

    /**
     * @return int
     */
    public function get_Size() {}

    /**
     * @param int $value
     * @return void
     */
    public function set_Size($value) {}

}
