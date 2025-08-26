<?php
declare(strict_types=1);

namespace System\Runtime\InteropServices\ComTypes;

/**
 * Stub generated from .NET type System.Runtime.InteropServices.ComTypes.IAdviseSink
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IAdviseSink
{
    /**
     * @param int $aspect
     * @param int $index
     * @return void
     */
    public function OnViewChange($aspect, $index);

    /**
     * @param \System\Runtime\InteropServices\ComTypes\IMoniker $moniker
     * @return void
     */
    public function OnRename($moniker);

    /**
     * @return void
     */
    public function OnSave();

    /**
     * @return void
     */
    public function OnClose();

}
