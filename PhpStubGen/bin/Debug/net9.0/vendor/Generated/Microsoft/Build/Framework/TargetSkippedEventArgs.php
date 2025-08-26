<?php
declare(strict_types=1);

namespace Microsoft\Build\Framework;

/**
 * Stub generated from .NET type Microsoft.Build.Framework.TargetSkippedEventArgs
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Arguments for the target skipped event.
 */
class TargetSkippedEventArgs extends \Microsoft\Build\Framework\BuildMessageEventArgs
{
    /**
     * @var \Microsoft\Build\Framework\TargetSkipReason
     * The reason why the target was skipped.
     */
    public $SkipReason;

    /**
     * @var string
     * Gets or sets the name of the target being skipped.
     */
    public $TargetName;

    /**
     * @var string
     * Gets or sets the parent target of the target being skipped.
     */
    public $ParentTarget;

    /**
     * @var string
     * File where this target was declared.
     */
    public $TargetFile;

    /**
     * @var \Microsoft\Build\Framework\TargetBuiltReason
     * Why the parent target built this target.
     */
    public $BuildReason;

    /**
     * @var bool
     * Whether the target succeeded originally.
     */
    public $OriginallySucceeded;

    /**
     * @var \Microsoft\Build\Framework\BuildEventContext
     * describing the original build of the target, or null if not available.
     */
    public $OriginalBuildEventContext;

    /**
     * @var string
     * The condition expression on the target declaration.
     */
    public $Condition;

    /**
     * @var string
     * The value of the condition expression as it was evaluated.
     */
    public $EvaluatedCondition;

    /**
     * @var string
     */
    public $Message;

}
