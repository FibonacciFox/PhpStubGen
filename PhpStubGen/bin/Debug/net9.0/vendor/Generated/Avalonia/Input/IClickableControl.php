<?php
declare(strict_types=1);

namespace Avalonia\Input;

/**
 * Stub generated from .NET type Avalonia.Input.IClickableControl
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IClickableControl
{
    /**
     * @property bool $IsEffectivelyEnabled Gets a value indicating whether this control and all its parents are enabled.
     * @property \Pchp\Core\ClrEvent $Click
     */
    /**
     * @return void
     */
    public function RaiseClick();

}
