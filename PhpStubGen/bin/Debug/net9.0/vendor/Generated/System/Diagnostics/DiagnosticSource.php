<?php
declare(strict_types=1);

namespace System\Diagnostics;

/**
 * Stub generated from .NET type System.Diagnostics.DiagnosticSource
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class DiagnosticSource
{
    /**
     * @method bool IsEnabled(string $name, \System\Object $arg1, \System\Object $arg2)
     */
    /**
     * @param string $name
     * @param \System\Object $value
     * @return void
     */
    public function Write($name, $value) {}

    /**
     * @param string $name
     * @return bool
     */
    public function IsEnabled($name) {}

    /**
     * @param \System\Diagnostics\Activity $activity
     * @param \System\Object $args
     * @return \System\Diagnostics\Activity
     */
    public function StartActivity($activity, $args) {}

    /**
     * @param \System\Diagnostics\Activity $activity
     * @param \System\Object $args
     * @return void
     */
    public function StopActivity($activity, $args) {}

    /**
     * @param \System\Diagnostics\Activity $activity
     * @param \System\Object $payload
     * @return void
     */
    public function OnActivityImport($activity, $payload) {}

    /**
     * @param \System\Diagnostics\Activity $activity
     * @param \System\Object $payload
     * @return void
     */
    public function OnActivityExport($activity, $payload) {}

}
