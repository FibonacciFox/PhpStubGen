<?php
declare(strict_types=1);

namespace System\Diagnostics;

/**
 * Stub generated from .NET type System.Diagnostics.Activity
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class Activity implements \System\IDisposable
{
    /**
     * @var bool
     */
    public static $ForceDefaultIdFormat;

    /**
     * @var \System\Diagnostics\ActivityStatusCode
     */
    public $Status;

    /**
     * @var string
     */
    public $StatusDescription;

    /**
     * @var bool
     */
    public $HasRemoteParent;

    /**
     * @var \System\Diagnostics\Activity
     */
    public static $Current;

    /**
     * @var \System\Diagnostics\ActivityKind
     */
    public $Kind;

    /**
     * @var string
     */
    public $OperationName;

    /**
     * @var string
     */
    public $DisplayName;

    /**
     * @var \System\Diagnostics\ActivitySource
     */
    public $Source;

    /**
     * @var \System\Diagnostics\Activity
     */
    public $Parent;

    /**
     * @var \System\TimeSpan
     */
    public $Duration;

    /**
     * @var \System\DateTime
     */
    public $StartTimeUtc;

    /**
     * @var string
     */
    public $Id;

    /**
     * @var string
     */
    public $ParentId;

    /**
     * @var string
     */
    public $RootId;

    /**
     * @var \System\Diagnostics\ActivityContext
     */
    public $Context;

    /**
     * @var string
     */
    public $TraceStateString;

    /**
     * @var \System\Diagnostics\ActivitySpanId
     */
    public $SpanId;

    /**
     * @var \System\Diagnostics\ActivityTraceId
     */
    public $TraceId;

    /**
     * @var bool
     */
    public $Recorded;

    /**
     * @var bool
     */
    public $IsAllDataRequested;

    /**
     * @var \System\Diagnostics\ActivityTraceFlags
     */
    public $ActivityTraceFlags;

    /**
     * @var \System\Diagnostics\ActivitySpanId
     */
    public $ParentSpanId;

    /**
     * @var \System\Diagnostics\ActivityIdFormat
     */
    public static $DefaultIdFormat;

    /**
     * @var bool
     */
    public $IsStopped;

    /**
     * @var \System\Diagnostics\ActivityIdFormat
     */
    public $IdFormat;

    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->CurrentChanged->add(callable $callback);
     */
    public static $CurrentChanged;

    /**
     * @method \System\Diagnostics\Activity AddTag(string $key, \System\Object $value)
     * @method \System\Diagnostics\Activity SetParentId(\System\Diagnostics\ActivityTraceId $traceId, \System\Diagnostics\ActivitySpanId $spanId, \System\Diagnostics\ActivityTraceFlags $activityTraceFlags)
     */
    /**
     * @param \System\Diagnostics\ActivityStatusCode $code
     * @param string $description
     * @return \System\Diagnostics\Activity
     */
    public function SetStatus($code, $description = null) {}

    /**
     * @param string $key
     * @return string
     */
    public function GetBaggageItem($key) {}

    /**
     * @param string $key
     * @return \System\Object
     */
    public function GetTagItem($key) {}

    /**
     * @param string $key
     * @param string $value
     * @return \System\Diagnostics\Activity
     */
    public function AddTag($key, $value) {}

    /**
     * @param string $key
     * @param \System\Object $value
     * @return \System\Diagnostics\Activity
     */
    public function SetTag($key, $value) {}

    /**
     * @param \System\Diagnostics\ActivityEvent $e
     * @return \System\Diagnostics\Activity
     */
    public function AddEvent($e) {}

    /**
     * @param \System\Diagnostics\ActivityLink $link
     * @return \System\Diagnostics\Activity
     */
    public function AddLink($link) {}

    /**
     * @param string $key
     * @param string $value
     * @return \System\Diagnostics\Activity
     */
    public function AddBaggage($key, $value) {}

    /**
     * @param string $key
     * @param string $value
     * @return \System\Diagnostics\Activity
     */
    public function SetBaggage($key, $value) {}

    /**
     * @param string $parentId
     * @return \System\Diagnostics\Activity
     */
    public function SetParentId($parentId) {}

    /**
     * @param \System\DateTime $startTimeUtc
     * @return \System\Diagnostics\Activity
     */
    public function SetStartTime($startTimeUtc) {}

    /**
     * @param \System\DateTime $endTimeUtc
     * @return \System\Diagnostics\Activity
     */
    public function SetEndTime($endTimeUtc) {}

    /**
     * @return \System\Diagnostics\Activity
     */
    public function Start() {}

    /**
     * @return void
     */
    public function Stop() {}

    /**
     * @param \System\Diagnostics\ActivityIdFormat $format
     * @return \System\Diagnostics\Activity
     */
    public function SetIdFormat($format) {}

    /**
     * @return void
     */
    public function Dispose() {}

    /**
     * @param string $propertyName
     * @param \System\Object $propertyValue
     * @return void
     */
    public function SetCustomProperty($propertyName, $propertyValue) {}

    /**
     * @param string $propertyName
     * @return \System\Object
     */
    public function GetCustomProperty($propertyName) {}

}
