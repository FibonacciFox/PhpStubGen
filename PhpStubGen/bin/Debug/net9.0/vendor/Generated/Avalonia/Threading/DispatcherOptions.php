<?php
declare(strict_types=1);

namespace Avalonia\Threading;

/**
 * Stub generated from .NET type Avalonia.Threading.DispatcherOptions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * AppBuilder options for configuring the .
 */
class DispatcherOptions
{
    /**
     * @var \System\TimeSpan
     * Gets or sets a timeout after which the dispatcher will start prioritizing input events over rendering. The default value is 1 second.
     */
    public $InputStarvationTimeout;

}
