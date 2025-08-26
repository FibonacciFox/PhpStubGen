<?php
declare(strict_types=1);

namespace Microsoft\Build\Framework;

/**
 * Stub generated from .NET type Microsoft.Build.Framework.TargetStartedEventArgs
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Arguments for target started events
 */
class TargetStartedEventArgs extends \Microsoft\Build\Framework\BuildStatusEventArgs
{
    /**
     * @var string
     * target name
     */
    public $TargetName;

    /**
     * @var string
     * Target which caused this target to build
     */
    public $ParentTarget;

    /**
     * @var string
     * Project file associated with event.
     */
    public $ProjectFile;

    /**
     * @var string
     * File where this target was declared.
     */
    public $TargetFile;

    /**
     * @var \Microsoft\Build\Framework\TargetBuiltReason
     * Why this target was built by its parent.
     */
    public $BuildReason;

    /**
     * @var string
     */
    public $Message;

}
