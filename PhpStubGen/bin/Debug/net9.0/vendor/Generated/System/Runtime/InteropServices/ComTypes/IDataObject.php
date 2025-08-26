<?php
declare(strict_types=1);

namespace System\Runtime\InteropServices\ComTypes;

/**
 * Stub generated from .NET type System.Runtime.InteropServices.ComTypes.IDataObject
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IDataObject
{
    /**
     * @param \System\Runtime\InteropServices\ComTypes\DATADIR $direction
     * @return \System\Runtime\InteropServices\ComTypes\IEnumFORMATETC
     */
    public function EnumFormatEtc($direction);

    /**
     * @param int $connection
     * @return void
     */
    public function DUnadvise($connection);

}
