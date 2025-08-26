<?php
declare(strict_types=1);

namespace System\Diagnostics\Tracing;

/**
 * Stub generated from .NET type System.Diagnostics.Tracing.EventSource
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class EventSource implements \System\IDisposable
{
    /**
     * @var string
     */
    public $Name;

    /**
     * @var \System\Guid
     */
    public $Guid;

    /**
     * @var \System\Diagnostics\Tracing\EventSourceSettings
     */
    public $Settings;

    /**
     * @var \System\Exception
     */
    public $ConstructionException;

    /**
     * @var \System\Guid
     */
    public static $CurrentThreadActivityId;

    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->EventCommandExecuted->add(callable $callback);
     */
    public $EventCommandExecuted;

    /**
     * @method bool IsEnabled(\System\Diagnostics\Tracing\EventLevel $level, \System\Diagnostics\Tracing\EventKeywords $keywords)
     * @method bool IsEnabled(\System\Diagnostics\Tracing\EventLevel $level, \System\Diagnostics\Tracing\EventKeywords $keywords, \System\Diagnostics\Tracing\EventChannel $channel)
     * @method string GenerateManifest(\System\Type $eventSourceType, string $assemblyPathToIncludeInManifest, \System\Diagnostics\Tracing\EventManifestOptions $flags)
     * @method void Write(string $eventName, \System\Diagnostics\Tracing\EventSourceOptions $options)
     */
    /**
     * @return bool
     */
    public function IsEnabled() {}

    /**
     * @param \System\Type $eventSourceType
     * @return \System\Guid
     */
    public static function GetGuid($eventSourceType) {}

    /**
     * @param \System\Type $eventSourceType
     * @return string
     */
    public static function GetName($eventSourceType) {}

    /**
     * @param \System\Type $eventSourceType
     * @param string $assemblyPathToIncludeInManifest
     * @return string
     */
    public static function GenerateManifest($eventSourceType, $assemblyPathToIncludeInManifest) {}

    /**
     * @param string $key
     * @return string
     */
    public function GetTrait($key) {}

    /**
     * @return string
     */
    public function ToString() {}

    /**
     * @param \System\Guid $activityId
     * @return void
     */
    public static function SetCurrentThreadActivityId($activityId) {}

    /**
     * @return void
     */
    public function Dispose() {}

    /**
     * @param string $eventName
     * @return void
     */
    public function Write($eventName) {}

}
