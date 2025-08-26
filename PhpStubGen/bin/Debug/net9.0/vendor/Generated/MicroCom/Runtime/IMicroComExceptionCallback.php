<?php
declare(strict_types=1);

namespace MicroCom\Runtime;

/**
 * Stub generated from .NET type MicroCom.Runtime.IMicroComExceptionCallback
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IMicroComExceptionCallback
{
    /**
     * @param \System\Exception $e
     * @return void
     */
    public function RaiseException($e);

}
