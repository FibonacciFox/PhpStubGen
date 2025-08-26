<?php
declare(strict_types=1);

namespace System\Data\SqlClient;

/**
 * Stub generated from .NET type System.Data.SqlClient.SqlParameter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a parameter to a  and optionally its mapping to  columns. This class cannot be inherited. For more information on parameters, see Configuring Parameters and Parameter Data Types.
 */
class SqlParameter extends \System\Data\Common\DbParameter implements \System\ICloneable
{
    /**
     * @var \System\Data\SqlTypes\SqlCompareOptions
     * Gets or sets the  object that defines how string comparisons should be performed for this parameter.
     */
    public $CompareInfo;

    /**
     * @var \System\Data\DbType
     * Gets or sets the  of the parameter.
     */
    public $DbType;

    /**
     * @var \System\Data\ParameterDirection
     * Gets or sets a value that indicates whether the parameter is input-only, output-only, bidirectional, or a stored procedure return value parameter.
     */
    public $Direction;

    /**
     * @var bool
     * Gets or sets a value that indicates whether the parameter accepts null values.  is not used to validate the parameter's value and will not prevent sending or receiving a null value when executing a command.
     */
    public $IsNullable;

    /**
     * @var int
     * Gets or sets the locale identifier that determines conventions and language for a particular region.
     */
    public $LocaleId;

    /**
     * @var int
     * Gets or sets the offset to the  property.
     */
    public $Offset;

    /**
     * @var string
     * Gets or sets the name of the .
     */
    public $ParameterName;

    /**
     * @var int
     * Gets or sets the maximum number of digits used to represent the  property.
     */
    public $Precision;

    /**
     * @var int
     * Gets or sets the number of decimal places to which  is resolved.
     */
    public $Scale;

    /**
     * @var int
     * Gets or sets the maximum size, in bytes, of the data within the column.
     */
    public $Size;

    /**
     * @var string
     * Gets or sets the name of the source column mapped to the  and used for loading or returning the
     */
    public $SourceColumn;

    /**
     * @var bool
     * Sets or gets a value which indicates whether the source column is nullable. This allows  to correctly generate Update statements for nullable columns.
     */
    public $SourceColumnNullMapping;

    /**
     * @var \System\Data\DataRowVersion
     * Gets or sets the  to use when you load
     */
    public $SourceVersion;

    /**
     * @var \System\Data\SqlDbType
     * Gets or sets the  of the parameter.
     */
    public $SqlDbType;

    /**
     * @var \System\Object
     * Gets or sets the value of the parameter as an SQL type.
     */
    public $SqlValue;

    /**
     * @var string
     * Gets or sets the type name for a table-valued parameter.
     */
    public $TypeName;

    /**
     * @var string
     * Gets or sets a  that represents a user-defined type as a parameter.
     */
    public $UdtTypeName;

    /**
     * @var \System\Object
     * Gets or sets the value of the parameter.
     */
    public $Value;

    /**
     * @var string
     * Gets the name of the database where the schema collection for this XML instance is located.
     */
    public $XmlSchemaCollectionDatabase;

    /**
     * @var string
     * Gets the name of the schema collection for this XML instance.
     */
    public $XmlSchemaCollectionName;

    /**
     * @var string
     * The owning relational schema where the schema collection for this XML instance is located.
     */
    public $XmlSchemaCollectionOwningSchema;

    /**
     * Resets the type associated with this .
     * @return void
     */
    public function ResetDbType() {}

    /**
     * Resets the type associated with this .
     * @return void
     */
    public function ResetSqlDbType() {}

    /**
     * Gets a string that contains the .
     * @return string A string that contains the .
     */
    public function ToString() {}

    /**
     * @return \System\Object
     */
    public function Clone() {}

}
