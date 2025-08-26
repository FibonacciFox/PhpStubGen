<?php
declare(strict_types=1);

namespace System\Runtime\CompilerServices;

/**
 * Stub generated from .NET type System.Runtime.CompilerServices.INotifyCompletion
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface INotifyCompletion
{
    /**
     * @param \System\Action $continuation
     * @return void
     */
    public function OnCompleted($continuation);

}
