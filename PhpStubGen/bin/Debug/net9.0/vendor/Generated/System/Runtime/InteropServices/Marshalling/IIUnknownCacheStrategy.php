<?php
declare(strict_types=1);

namespace System\Runtime\InteropServices\Marshalling;

/**
 * Stub generated from .NET type System.Runtime.InteropServices.Marshalling.IIUnknownCacheStrategy
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IIUnknownCacheStrategy
{
    /**
     * @param \System\RuntimeTypeHandle $handle
     * @param \System\Runtime\InteropServices\Marshalling\IIUnknownCacheStrategy\TableInfo $info
     * @return bool
     */
    public function TrySetTableInfo($handle, $info);

    /**
     * @param \System\Runtime\InteropServices\Marshalling\IIUnknownStrategy $unknownStrategy
     * @return void
     */
    public function Clear($unknownStrategy);

}
