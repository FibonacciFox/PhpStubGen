<?php
declare(strict_types=1);

namespace Microsoft\Build\Framework;

/**
 * Stub generated from .NET type Microsoft.Build.Framework.BuildEventArgs
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * This class encapsulates the default data associated with build events. It is intended to be extended/sub-classed.
 */
abstract class BuildEventArgs extends \System\EventArgs
{
    /**
     * @var \System\DateTime
     * The time when event was raised.
     */
    public $Timestamp;

    /**
     * @var int
     * The thread that raised event.
     */
    public $ThreadId;

    /**
     * @var string
     * Text of event.
     */
    public $Message;

    /**
     * @var string
     * Custom help keyword associated with event.
     */
    public $HelpKeyword;

    /**
     * @var string
     * Name of the object sending this event.
     */
    public $SenderName;

    /**
     * @var \Microsoft\Build\Framework\BuildEventContext
     * Event contextual information for the build event argument
     */
    public $BuildEventContext;

}
