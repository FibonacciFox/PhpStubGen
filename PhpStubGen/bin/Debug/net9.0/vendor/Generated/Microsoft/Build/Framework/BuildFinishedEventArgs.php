<?php
declare(strict_types=1);

namespace Microsoft\Build\Framework;

/**
 * Stub generated from .NET type Microsoft.Build.Framework.BuildFinishedEventArgs
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * This class represents the event arguments for build finished events.
 */
class BuildFinishedEventArgs extends \Microsoft\Build\Framework\BuildStatusEventArgs
{
    /**
     * @var bool
     * Succeeded is true if the build succeeded; false otherwise.
     */
    public $Succeeded;

}
