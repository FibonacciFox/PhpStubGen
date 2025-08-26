<?php
declare(strict_types=1);

namespace Microsoft\Build\Framework;

/**
 * Stub generated from .NET type Microsoft.Build.Framework.TargetFinishedEventArgs
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Arguments for target finished events
 */
class TargetFinishedEventArgs extends \Microsoft\Build\Framework\BuildStatusEventArgs
{
    /**
     * @var string
     * Target name
     */
    public $TargetName;

    /**
     * @var bool
     * True if target built successfully, false otherwise
     */
    public $Succeeded;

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
     * @var \System\Collections\IEnumerable
     * Target outputs
     */
    public $TargetOutputs;

    /**
     * @var string
     */
    public $Message;

}
