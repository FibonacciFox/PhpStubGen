<?php
declare(strict_types=1);

namespace System\Data\SqlClient;

/**
 * Stub generated from .NET type System.Data.SqlClient.SqlCredential
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * provides a more secure way to specify the password for a login attempt using SQL Server Authentication. is comprised of a user id and a password that will be used for SQL Server Authentication. The password in a  object is of type . cannot be inherited. Windows Authentication () remains the most secure way to log in to a SQL Server database.
 */
class SqlCredential
{
    /**
     * @var \System\Security\SecureString
     * Gets the password component of the  object.
     */
    public $Password;

    /**
     * @var string
     * Gets the user ID component of the  object.
     */
    public $UserId;

}
