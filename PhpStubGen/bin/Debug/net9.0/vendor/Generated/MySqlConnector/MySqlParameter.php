<?php
declare(strict_types=1);

namespace MySqlConnector;

/**
 * Stub generated from .NET type MySqlConnector.MySqlParameter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class MySqlParameter extends \System\Data\Common\DbParameter implements \System\ICloneable
{
    /**
     * @var \System\Data\DbType
     */
    public $DbType;

    /**
     * @var \MySqlConnector\MySqlDbType
     */
    public $MySqlDbType;

    /**
     * @var \System\Data\ParameterDirection
     */
    public $Direction;

    /**
     * @var bool
     */
    public $IsNullable;

    /**
     * @var int
     */
    public $Precision;

    /**
     * @var int
     */
    public $Scale;

    /**
     * @var string
     */
    public $ParameterName;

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
     * @return \MySqlConnector\MySqlParameter
     */
    public function Clone() {}

}
