<?php
declare(strict_types=1);

namespace MicroCom\Runtime;

/**
 * Stub generated from .NET type MicroCom.Runtime.IMicroComShadowContainer
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IMicroComShadowContainer
{
    /**
     * @property \MicroCom\Runtime\MicroComShadow $Shadow
     */
    /**
     * @return void
     */
    public function OnReferencedFromNative();

    /**
     * @return void
     */
    public function OnUnreferencedFromNative();

}
