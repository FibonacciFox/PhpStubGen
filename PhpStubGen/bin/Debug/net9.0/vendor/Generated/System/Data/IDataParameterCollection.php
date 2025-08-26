<?php
declare(strict_types=1);

namespace System\Data;

/**
 * Stub generated from .NET type System.Data.IDataParameterCollection
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IDataParameterCollection extends \System\Collections\IList
{
    /**
     * @param string $parameterName
     * @return bool
     */
    public function Contains($parameterName);

    /**
     * @param string $parameterName
     * @return int
     */
    public function IndexOf($parameterName);

    /**
     * @param string $parameterName
     * @return void
     */
    public function RemoveAt($parameterName);

}
