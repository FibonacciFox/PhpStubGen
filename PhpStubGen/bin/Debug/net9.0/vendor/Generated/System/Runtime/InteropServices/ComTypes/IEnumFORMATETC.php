<?php
declare(strict_types=1);

namespace System\Runtime\InteropServices\ComTypes;

/**
 * Stub generated from .NET type System.Runtime.InteropServices.ComTypes.IEnumFORMATETC
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IEnumFORMATETC
{
    /**
     * @param int $celt
     * @param array $rgelt
     * @param array $pceltFetched
     * @return int
     */
    public function Next($celt, $rgelt, $pceltFetched);

    /**
     * @param int $celt
     * @return int
     */
    public function Skip($celt);

    /**
     * @return int
     */
    public function Reset();

}
