<?php
declare(strict_types=1);

namespace Pchp\Core\Utilities;

/**
 * Stub generated from .NET type Pchp.Core.Utilities.ObjectPools
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class ObjectPools
{
    /**
     * Gets pooled instance of .
     * @return \System\Text\StringBuilder
     */
    public static function GetStringBuilder() {}

    /**
     * Returns instance to pool.
     * @param \System\Text\StringBuilder $sb
     * @return void
     */
    public static function Return($sb) {}

    /**
     * Gets the  value as string and return the instance to the .
     * @param \System\Text\StringBuilder $sb String builder instance.
     * @return string string.
     */
    public static function GetStringAndReturn($sb) {}

}
