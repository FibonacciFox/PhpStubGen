<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.IDeferredContent
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a deferred content.
 */
interface IDeferredContent
{
    /**
     * Builds the deferred content using the specified service provider.
     * @param \System\IServiceProvider $serviceProvider The service provider to use.
     * @return \System\Object The built content.
     */
    public function Build($serviceProvider);

}
