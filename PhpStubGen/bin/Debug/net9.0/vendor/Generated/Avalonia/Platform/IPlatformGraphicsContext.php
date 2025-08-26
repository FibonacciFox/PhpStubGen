<?php
declare(strict_types=1);

namespace Avalonia\Platform;

/**
 * Stub generated from .NET type Avalonia.Platform.IPlatformGraphicsContext
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IPlatformGraphicsContext extends \System\IDisposable, \Avalonia\Platform\IOptionalFeatureProvider
{
    /**
     * @property bool $IsLost
     */
    /**
     * @return \System\IDisposable
     */
    public function EnsureCurrent();

}
