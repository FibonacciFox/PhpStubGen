<?php
declare(strict_types=1);

namespace Microsoft\Build\Framework;

/**
 * Stub generated from .NET type Microsoft.Build.Framework.ProjectEvaluationStartedEventArgs
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Arguments for the project evaluation started event.
 */
class ProjectEvaluationStartedEventArgs extends \Microsoft\Build\Framework\BuildStatusEventArgs
{
    /**
     * @var string
     * Gets or sets the full path of the project that started evaluation.
     */
    public $ProjectFile;

}
