<?php
declare(strict_types=1);

namespace System\Data\SqlClient;

/**
 * Stub generated from .NET type System.Data.SqlClient.SqlCommandBuilder
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Automatically generates single-table commands that are used to reconcile changes made to a  with the associated SQL Server database. This class cannot be inherited.
 */
class SqlCommandBuilder extends \System\Data\Common\DbCommandBuilder
{
    /**
     * @var \System\Data\Common\CatalogLocation
     * Sets or gets the  for an instance of the  class.
     */
    public $CatalogLocation;

    /**
     * @var string
     * Sets or gets a string used as the catalog separator for an instance of the  class.
     */
    public $CatalogSeparator;

    /**
     * @var \System\Data\SqlClient\SqlDataAdapter
     * Gets or sets a  object for which Transact-SQL statements are automatically generated.
     */
    public $DataAdapter;

    /**
     * @var string
     * Gets or sets the starting character or characters to use when specifying SQL Server database objects, such as tables or columns, whose names contain characters such as spaces or reserved tokens.
     */
    public $QuotePrefix;

    /**
     * @var string
     * Gets or sets the ending character or characters to use when specifying SQL Server database objects, such as tables or columns, whose names contain characters such as spaces or reserved tokens.
     */
    public $QuoteSuffix;

    /**
     * @var string
     * Gets or sets the character to be used for the separator between the schema identifier and any other identifiers.
     */
    public $SchemaSeparator;

    /**
     * @method \System\Data\SqlClient\SqlCommand GetDeleteCommand(bool $useColumnsForParameterNames)
     * @method \System\Data\SqlClient\SqlCommand GetInsertCommand(bool $useColumnsForParameterNames)
     * @method \System\Data\SqlClient\SqlCommand GetUpdateCommand(bool $useColumnsForParameterNames)
     */
    /**
     * Retrieves parameter information from the stored procedure specified in the  and populates the  collection of the specified  object.
     * @param \System\Data\SqlClient\SqlCommand $command The  referencing the stored procedure from which the parameter information is to be derived. The derived parameters are added to the  collection of the .
     * @return void
     */
    public static function DeriveParameters($command) {}

    /**
     * Gets the automatically generated  object required to perform deletions on the database.
     * @return \System\Data\SqlClient\SqlCommand The automatically generated  object required to perform deletions.
     */
    public function GetDeleteCommand() {}

    /**
     * Gets the automatically generated  object required to perform insertions on the database.
     * @return \System\Data\SqlClient\SqlCommand The automatically generated  object required to perform insertions.
     */
    public function GetInsertCommand() {}

    /**
     * Gets the automatically generated  object required to perform updates on the database.
     * @return \System\Data\SqlClient\SqlCommand The automatically generated  object that is required to perform updates.
     */
    public function GetUpdateCommand() {}

    /**
     * Given an unquoted identifier in the correct catalog case, returns the correct quoted form of that identifier. This includes correctly escaping any embedded quotes in the identifier.
     * @param string $unquotedIdentifier The original unquoted identifier.
     * @return string The quoted version of the identifier. Embedded quotes within the identifier are correctly escaped.
     */
    public function QuoteIdentifier($unquotedIdentifier) {}

    /**
     * Given a quoted identifier, returns the correct unquoted form of that identifier. This includes correctly unescaping any embedded quotes in the identifier.
     * @param string $quotedIdentifier The identifier that will have its embedded quotes removed.
     * @return string The unquoted identifier, with embedded quotes properly unescaped.
     */
    public function UnquoteIdentifier($quotedIdentifier) {}

}
