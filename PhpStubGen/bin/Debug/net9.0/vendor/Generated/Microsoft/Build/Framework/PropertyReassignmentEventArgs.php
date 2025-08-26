<?php
declare(strict_types=1);

namespace Microsoft\Build\Framework;

/**
 * Stub generated from .NET type Microsoft.Build.Framework.PropertyReassignmentEventArgs
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The argument for a property reassignment event.
 */
class PropertyReassignmentEventArgs extends \Microsoft\Build\Framework\BuildMessageEventArgs
{
    /**
     * @var string
     * The name of the property whose value was reassigned.
     */
    public $PropertyName;

    /**
     * @var string
     * The previous value of the reassigned property.
     */
    public $PreviousValue;

    /**
     * @var string
     * The new value of the reassigned property.
     */
    public $NewValue;

    /**
     * @var string
     * The location of the reassignment.
     */
    public $Location;

    /**
     * @var string
     */
    public $Message;

}
