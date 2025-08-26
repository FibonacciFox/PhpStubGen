<?php
declare(strict_types=1);

namespace Avalonia\MicroCom;

/**
 * Stub generated from .NET type Avalonia.MicroCom.CallbackBase
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class CallbackBase implements \MicroCom\Runtime\IUnknown, \MicroCom\Runtime\IMicroComShadowContainer
{
    /**
     * @var bool
     */
    public $IsDestroyed;

    /**
     * @var \MicroCom\Runtime\MicroComShadow
     */
    public $Shadow;

    /**
     * @return void
     */
    public function Dispose() {}

    /**
     * @return void
     */
    public function OnReferencedFromNative() {}

    /**
     * @return void
     */
    public function OnUnreferencedFromNative() {}

    /**
     * @return \MicroCom\Runtime\MicroComShadow
     */
    public function get_Shadow() {}

    /**
     * @param \MicroCom\Runtime\MicroComShadow $value
     * @return void
     */
    public function set_Shadow($value) {}

}
