<?php
declare(strict_types=1);

namespace Avalonia\Threading;

/**
 * Stub generated from .NET type Avalonia.Threading.IControlledDispatcherImpl
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IControlledDispatcherImpl extends \Avalonia\Threading\IDispatcherImplWithPendingInput
{
    /**
     * @param \System\Threading\CancellationToken $token
     * @return void
     */
    public function RunLoop($token);

}
