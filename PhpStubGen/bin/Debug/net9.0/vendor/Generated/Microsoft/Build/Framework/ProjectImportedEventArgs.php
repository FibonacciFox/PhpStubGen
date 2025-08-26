<?php
declare(strict_types=1);

namespace Microsoft\Build\Framework;

/**
 * Stub generated from .NET type Microsoft.Build.Framework.ProjectImportedEventArgs
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Arguments for the project imported event.
 */
class ProjectImportedEventArgs extends \Microsoft\Build\Framework\BuildMessageEventArgs
{
    /**
     * @var string
     * Gets or sets the original value of the Project attribute.
     */
    public $UnexpandedProject;

    /**
     * @var string
     * Gets or sets the full path to the project file that was imported. Will be null if the import statement was a glob and no files matched, or the condition (if any) evaluated to false.
     */
    public $ImportedProjectFile;

    /**
     * @var bool
     * Gets or sets if this import was ignored. Ignoring imports is controlled by ProjectLoadSettings. This is only set when an import would have been included but was ignored to due being invalid. This does not include when a globbed import returned no matches, or a conditioned import that evaluated to false.
     */
    public $ImportIgnored;

}
