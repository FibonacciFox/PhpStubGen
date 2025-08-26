<?php
declare(strict_types=1);

namespace Pchp\Core;

/**
 * Stub generated from .NET type Pchp.Core.IStaticInit
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * If implemented on a request-static holder, context performs its one-time initialization.
 */
interface IStaticInit
{
    /**
     * One-time initialization routine called by context when instance is created.
     * @param \Pchp\Core\Context $ctx
     * @return void
     */
    public function Init($ctx);

}
