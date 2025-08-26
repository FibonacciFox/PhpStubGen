<?php
declare(strict_types=1);

namespace Avalonia\Threading;

/**
 * Stub generated from .NET type Avalonia.Threading.DispatcherPriorityAwaitable
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class DispatcherPriorityAwaitable implements \System\Runtime\CompilerServices\INotifyCompletion
{
    /**
     * @var bool
     */
    public $IsCompleted;

    /**
     * @param \System\Action $continuation
     * @return void
     */
    public function OnCompleted($continuation) {}

    /**
     * @return void
     */
    public function GetResult() {}

    /**
     * @return \Avalonia\Threading\DispatcherPriorityAwaitable
     */
    public function GetAwaiter() {}

}
