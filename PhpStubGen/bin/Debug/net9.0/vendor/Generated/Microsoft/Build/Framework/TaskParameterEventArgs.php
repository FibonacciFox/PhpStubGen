<?php
declare(strict_types=1);

namespace Microsoft\Build\Framework;

/**
 * Stub generated from .NET type Microsoft.Build.Framework.TaskParameterEventArgs
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * This class is used by tasks to log their parameters (input, output). The intrinsic ItemGroupIntrinsicTask to add or remove items also uses this class.
 */
class TaskParameterEventArgs extends \Microsoft\Build\Framework\BuildMessageEventArgs
{
    /**
     * @var \Microsoft\Build\Framework\TaskParameterMessageKind
     * The kind of event represented by this instance.
     */
    public $Kind;

    /**
     * @var string
     * The name of the parameter if  is  or , null otherwise.
     */
    public $ParameterName;

    /**
     * @var string
     * The name of the property if  is  and the task output is assigned to a property, null otherwise.
     */
    public $PropertyName;

    /**
     * @var string
     * The name of the item being manipulated, e.g. "Compile" if this is an item operation. If this object represents a task input, this property should be set to the same value as  for backward compatibility. Similarly, if this object represents a task output assigned to a property, this should be set to the same value as  for backward compatibility.
     */
    public $ItemType;

    /**
     * @var \System\Collections\IList
     * The values being manipulated (added, removed, passed to/from task).
     */
    public $Items;

    /**
     * @var bool
     * True if the  string should include metadata.
     */
    public $LogItemMetadata;

    /**
     * @var string
     */
    public $Message;

}
