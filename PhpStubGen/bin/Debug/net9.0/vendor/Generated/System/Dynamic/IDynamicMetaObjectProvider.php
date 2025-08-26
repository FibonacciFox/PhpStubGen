<?php
declare(strict_types=1);

namespace System\Dynamic;

/**
 * Stub generated from .NET type System.Dynamic.IDynamicMetaObjectProvider
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IDynamicMetaObjectProvider
{
    /**
     * @param \System\Linq\Expressions\Expression $parameter
     * @return \System\Dynamic\DynamicMetaObject
     */
    public function GetMetaObject($parameter);

}
