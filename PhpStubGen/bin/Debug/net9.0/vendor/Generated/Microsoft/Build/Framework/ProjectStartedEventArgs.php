<?php
declare(strict_types=1);

namespace Microsoft\Build\Framework;

/**
 * Stub generated from .NET type Microsoft.Build.Framework.ProjectStartedEventArgs
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Arguments for project started events
 */
class ProjectStartedEventArgs extends \Microsoft\Build\Framework\BuildStatusEventArgs
{
    /**
     * @var int
     * Gets the identifier of the project.
     */
    public $ProjectId;

    /**
     * @var \Microsoft\Build\Framework\BuildEventContext
     * Event context information, where the event was fired from in terms of the build location
     */
    public $ParentProjectBuildEventContext;

    /**
     * @var string
     * Project name
     */
    public $ProjectFile;

    /**
     * @var string
     * Targets that we will build in the project
     */
    public $TargetNames;

    /**
     * @var string
     * Gets the tools version used to evaluate this project.
     */
    public $ToolsVersion;

    /**
     * @var \System\Collections\IEnumerable
     * List of properties in this project. This is a live, read-only list.
     */
    public $Properties;

    /**
     * @var \System\Collections\IEnumerable
     * List of items in this project. This is a live, read-only list.
     */
    public $Items;

    /**
     * @var string
     */
    public $Message;

}
