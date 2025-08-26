<?php
declare(strict_types=1);

namespace Pchp\Library\Database;

/**
 * Stub generated from .NET type Pchp.Library.Database.StatementResource
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a parameterized SQL statement.
 */
abstract class StatementResource extends \Pchp\Core\PhpResource
{
    /**
     * @var \Pchp\Library\Database\ConnectionResource
     * Connection resource associated with the statement.
     */
    public $Connection;

    /**
     * Adds a parameter to variable binding.
     * @param \System\Data\IDataParameter $parameter SQL parameter.
     * @param \Pchp\Core\PhpAlias $variable Passed PHP variable.
     * @param \Pchp\Library\Database\StatementResource\ParameterType $type Parameter type specified by user.
     * @return bool true if the binding succeeded.
     */
    public function AddBinding($parameter, $variable, $type) {}

    /**
     * Loads data from bound variables to the respective parameters.
     * @return array An array of parameters with loaded values.
     */
    public function PrepareParameters() {}

    /**
     * Writes parameter values back to the bound variables.
     * @return void
     */
    public function WriteParametersBack() {}

}
