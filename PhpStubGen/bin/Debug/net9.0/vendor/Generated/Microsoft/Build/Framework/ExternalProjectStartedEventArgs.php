<?php
declare(strict_types=1);

namespace Microsoft\Build\Framework;

/**
 * Stub generated from .NET type Microsoft.Build.Framework.ExternalProjectStartedEventArgs
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Arguments for external project started events
 */
class ExternalProjectStartedEventArgs extends \Microsoft\Build\Framework\CustomBuildEventArgs
{
    /**
     * @var string
     * Project name
     */
    public $ProjectFile;

    /**
     * @var string
     * Targets that we will build in the project. This may mean different things for different project types, our tasks will put something like Rebuild, Clean, etc. here. This may be null if the project is being built with the default target.
     */
    public $TargetNames;

}
