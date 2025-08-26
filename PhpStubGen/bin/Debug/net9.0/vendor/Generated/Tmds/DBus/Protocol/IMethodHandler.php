<?php
declare(strict_types=1);

namespace Tmds\DBus\Protocol;

/**
 * Stub generated from .NET type Tmds.DBus.Protocol.IMethodHandler
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IMethodHandler
{
    /**
     * @property string $Path
     */
    /**
     * @param \Tmds\DBus\Protocol\MethodContext $context
     * @return \System\Threading\Tasks\ValueTask
     */
    public function HandleMethodAsync($context);

    /**
     * @param \Tmds\DBus\Protocol\Message $message
     * @return bool
     */
    public function RunMethodHandlerSynchronously($message);

}
