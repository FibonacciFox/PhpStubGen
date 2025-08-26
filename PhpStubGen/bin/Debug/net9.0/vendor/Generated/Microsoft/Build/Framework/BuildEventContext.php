<?php
declare(strict_types=1);

namespace Microsoft\Build\Framework;

/**
 * Stub generated from .NET type Microsoft.Build.Framework.BuildEventContext
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Will provide location information for an event, this is especially needed in a multi processor environment
 */
class BuildEventContext
{
    /**
     * @var \Microsoft\Build\Framework\BuildEventContext
     * Returns a default invalid BuildEventContext
     */
    public static $Invalid;

    /**
     * @var int
     * Retrieves the Evaluation id.
     */
    public $EvaluationId;

    /**
     * @var int
     * NodeId where event took place
     */
    public $NodeId;

    /**
     * @var int
     * Id of the target the event was in when the event was fired
     */
    public $TargetId;

    /**
     * @var int
     * Retrieves the Project Context id.
     */
    public $ProjectContextId;

    /**
     * @var int
     * Retrieves the task id.
     */
    public $TaskId;

    /**
     * @var int
     * Retrieves the project instance id.
     */
    public $ProjectInstanceId;

    /**
     * @var int
     * Retrieves the Submission id.
     */
    public $SubmissionId;

    /**
     * @var int
     * Retrieves the BuildRequest id.  Note that this is not the same as the global request id on a BuildRequest or BuildResult.
     */
    public $BuildRequestId;

    /**
     * Retrieves a hash code for this BuildEventContext.
     * @return int
     */
    public function GetHashCode() {}

    /**
     * Compare a BuildEventContext with this BuildEventContext. A build event context is compared in the following way.  1. If the object references are the same the contexts are equivalent 2. If the object type is the same and the Id values in the context are the same, the contexts are equivalent
     * @param \System\Object $obj
     * @return bool
     */
    public function Equals($obj) {}

    /**
     * @return string
     */
    public function ToString() {}

}
