<?php
declare(strict_types=1);

namespace Microsoft\Build\Framework;

/**
 * Stub generated from .NET type Microsoft.Build.Framework.ProjectFinishedEventArgs
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Arguments for project finished events
 */
class ProjectFinishedEventArgs extends \Microsoft\Build\Framework\BuildStatusEventArgs
{
    /**
     * @var string
     * Project name
     */
    public $ProjectFile;

    /**
     * @var bool
     * True if project built successfully, false otherwise
     */
    public $Succeeded;

    /**
     * @var string
     */
    public $Message;

}
