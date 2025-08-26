<?php
declare(strict_types=1);

namespace MsBox\Avalonia\Base;

/**
 * Stub generated from .NET type MsBox.Avalonia.Base.IClose
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IClose
{
    /**
     * @return void
     */
    public function Close();

    /**
     * @param \System\Object $sender
     * @param \System\EventArgs $eventArgs
     * @return void
     */
    public function CloseWindow($sender, $eventArgs);

}
