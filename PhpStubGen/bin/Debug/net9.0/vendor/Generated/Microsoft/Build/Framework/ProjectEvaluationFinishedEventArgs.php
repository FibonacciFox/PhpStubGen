<?php
declare(strict_types=1);

namespace Microsoft\Build\Framework;

/**
 * Stub generated from .NET type Microsoft.Build.Framework.ProjectEvaluationFinishedEventArgs
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Arguments for the project evaluation finished event.
 */
class ProjectEvaluationFinishedEventArgs extends \Microsoft\Build\Framework\BuildStatusEventArgs
{
    /**
     * @var string
     * Gets or sets the full path of the project that started evaluation.
     */
    public $ProjectFile;

    /**
     * @var \System\Collections\IEnumerable
     * Global properties used during this evaluation.
     */
    public $GlobalProperties;

    /**
     * @var \System\Collections\IEnumerable
     * Final set of properties produced by this evaluation.
     */
    public $Properties;

    /**
     * @var \System\Collections\IEnumerable
     * Final set of items produced by this evaluation.
     */
    public $Items;

}
