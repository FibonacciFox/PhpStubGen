<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.IResourceHost2
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IResourceHost2 extends \Avalonia\Controls\IResourceHost
{
    /**
     * @property \Pchp\Core\ClrEvent $ResourcesChanged2
     */
    /**
     * @param \Avalonia\Controls\ResourcesChangedToken $token
     * @return void
     */
    public function NotifyHostedResourcesChanged($token);

}
