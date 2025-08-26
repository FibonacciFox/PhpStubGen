<?php
declare(strict_types=1);

namespace System\Diagnostics;

/**
 * Stub generated from .NET type System.Diagnostics.ActivitySource
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class ActivitySource implements \System\IDisposable
{
    /**
     * @var string
     */
    public $Name;

    /**
     * @var string
     */
    public $Version;

    /**
     * @return bool
     */
    public function HasListeners() {}

    /**
     * @param string $name
     * @param \System\Diagnostics\ActivityKind $kind
     * @return \System\Diagnostics\Activity
     */
    public function CreateActivity($name, $kind) {}

    /**
     * @param string $name
     * @param \System\Diagnostics\ActivityKind $kind
     * @return \System\Diagnostics\Activity
     */
    public function StartActivity($name = null, $kind = null) {}

    /**
     * @return void
     */
    public function Dispose() {}

    /**
     * @param \System\Diagnostics\ActivityListener $listener
     * @return void
     */
    public static function AddActivityListener($listener) {}

}
