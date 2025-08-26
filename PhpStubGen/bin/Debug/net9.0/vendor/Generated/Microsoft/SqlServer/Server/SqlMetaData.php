<?php
declare(strict_types=1);

namespace Microsoft\SqlServer\Server;

/**
 * Stub generated from .NET type Microsoft.SqlServer.Server.SqlMetaData
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Specifies and retrieves metadata information from parameters and columns of  objects. This class cannot be inherited.
 */
class SqlMetaData
{
    /**
     * @var \System\Data\SqlTypes\SqlCompareOptions
     * Gets the comparison rules used for the column or parameter.
     */
    public $CompareOptions;

    /**
     * @var \System\Data\DbType
     * Gets the data type of the column or parameter.
     */
    public $DbType;

    /**
     * @var bool
     * Indicates if the column in the table-valued parameter is unique.
     */
    public $IsUniqueKey;

    /**
     * @var int
     * Gets the locale ID of the column or parameter.
     */
    public $LocaleId;

    /**
     * @var int
     * Gets the length of , , and  data types.
     */
    public static $Max;

    /**
     * @var int
     * Gets the maximum length of the column or parameter.
     */
    public $MaxLength;

    /**
     * @var string
     * Gets the name of the column or parameter.
     */
    public $Name;

    /**
     * @var int
     * Gets the precision of the column or parameter.
     */
    public $Precision;

    /**
     * @var int
     * Gets the scale of the column or parameter.
     */
    public $Scale;

    /**
     * @var \System\Data\SqlClient\SortOrder
     * Returns the sort order for a column.
     */
    public $SortOrder;

    /**
     * @var int
     * Returns the ordinal of the sort column.
     */
    public $SortOrdinal;

    /**
     * @var \System\Data\SqlDbType
     * Gets the data type of the column or parameter.
     */
    public $SqlDbType;

    /**
     * @var \System\Type
     * Gets the common language runtime (CLR) type of a user-defined type (UDT).
     */
    public $Type;

    /**
     * @var string
     * Gets the three-part name of the user-defined type (UDT) or the SQL Server type represented by the instance.
     */
    public $TypeName;

    /**
     * @var bool
     * Reports whether this column should use the default server value.
     */
    public $UseServerDefault;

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
     * Gets the owning relational schema where the schema collection for this XML instance is located.
     */
    public $XmlSchemaCollectionOwningSchema;

    /**
     * @method int Adjust(int $value)
     * @method array Adjust(array $value)
     * @method \System\Char Adjust(\System\Char $value)
     * @method array Adjust(array $value)
     * @method \System\Data\SqlTypes\SqlBinary Adjust(\System\Data\SqlTypes\SqlBinary $value)
     * @method \System\Data\SqlTypes\SqlBoolean Adjust(\System\Data\SqlTypes\SqlBoolean $value)
     * @method \System\Data\SqlTypes\SqlByte Adjust(\System\Data\SqlTypes\SqlByte $value)
     * @method \System\Data\SqlTypes\SqlBytes Adjust(\System\Data\SqlTypes\SqlBytes $value)
     * @method \System\Data\SqlTypes\SqlChars Adjust(\System\Data\SqlTypes\SqlChars $value)
     * @method \System\Data\SqlTypes\SqlDateTime Adjust(\System\Data\SqlTypes\SqlDateTime $value)
     * @method \System\Data\SqlTypes\SqlDecimal Adjust(\System\Data\SqlTypes\SqlDecimal $value)
     * @method \System\Data\SqlTypes\SqlDouble Adjust(\System\Data\SqlTypes\SqlDouble $value)
     * @method \System\Data\SqlTypes\SqlGuid Adjust(\System\Data\SqlTypes\SqlGuid $value)
     * @method \System\Data\SqlTypes\SqlInt16 Adjust(\System\Data\SqlTypes\SqlInt16 $value)
     * @method \System\Data\SqlTypes\SqlInt32 Adjust(\System\Data\SqlTypes\SqlInt32 $value)
     * @method \System\Data\SqlTypes\SqlInt64 Adjust(\System\Data\SqlTypes\SqlInt64 $value)
     * @method \System\Data\SqlTypes\SqlMoney Adjust(\System\Data\SqlTypes\SqlMoney $value)
     * @method \System\Data\SqlTypes\SqlSingle Adjust(\System\Data\SqlTypes\SqlSingle $value)
     * @method \System\Data\SqlTypes\SqlString Adjust(\System\Data\SqlTypes\SqlString $value)
     * @method \System\Data\SqlTypes\SqlXml Adjust(\System\Data\SqlTypes\SqlXml $value)
     * @method \System\DateTime Adjust(\System\DateTime $value)
     * @method \System\DateTimeOffset Adjust(\System\DateTimeOffset $value)
     * @method float Adjust(float $value)
     * @method float Adjust(float $value)
     * @method \System\Guid Adjust(\System\Guid $value)
     * @method int Adjust(int $value)
     * @method int Adjust(int $value)
     * @method int Adjust(int $value)
     * @method \System\Object Adjust(\System\Object $value)
     * @method float Adjust(float $value)
     * @method string Adjust(string $value)
     * @method \System\TimeSpan Adjust(\System\TimeSpan $value)
     */
    /**
     * Validates the specified  value against the metadata, and adjusts the value if necessary.
     * @param bool $value The value to validate against the  instance.
     * @return bool The adjusted value as a .
     */
    public function Adjust($value) {}

    /**
     * Infers the metadata from the specified object and returns it as a  instance.
     * @param \System\Object $value The object used from which the metadata is inferred.
     * @param string $name The name assigned to the returned  instance.
     * @return \Microsoft\SqlServer\Server\SqlMetaData The inferred metadata as a  instance.
     */
    public static function InferFromValue($value, $name) {}

}
