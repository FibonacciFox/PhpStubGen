<?php
declare(strict_types=1);

namespace System\Diagnostics;

/**
 * Stub generated from .NET type System.Diagnostics.DiagnosticListener
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class DiagnosticListener extends \System\Diagnostics\DiagnosticSource implements \System\IDisposable
{
    /**
     * @var string
     */
    public $Name;

    /**
     * @method bool IsEnabled(string $name)
     * @method bool IsEnabled(string $name, \System\Object $arg1, \System\Object $arg2)
     */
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

    /**
     * @return void
     */
    public function Dispose() {}

    /**
     * @return string
     */
    public function ToString() {}

    /**
     * @return bool
     */
    public function IsEnabled() {}

    /**
     * @param string $name
     * @param \System\Object $value
     * @return void
     */
    public function Write($name, $value) {}

}
