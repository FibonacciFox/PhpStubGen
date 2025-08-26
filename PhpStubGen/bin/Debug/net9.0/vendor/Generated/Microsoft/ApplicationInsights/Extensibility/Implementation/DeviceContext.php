<?php
declare(strict_types=1);

namespace Microsoft\ApplicationInsights\Extensibility\Implementation;

/**
 * Stub generated from .NET type Microsoft.ApplicationInsights.Extensibility.Implementation.DeviceContext
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Encapsulates information about a device where an application is running.
 */
class DeviceContext
{
    /**
     * @var string
     * Gets or sets the type for the current device.
     */
    public $Type;

    /**
     * @var string
     * Gets or sets a device unique ID.
     */
    public $Id;

    /**
     * @var string
     * Gets or sets the operating system name.
     */
    public $OperatingSystem;

    /**
     * @var string
     * Gets or sets the device OEM for the current device.
     */
    public $OemName;

    /**
     * @var string
     * Gets or sets the device model for the current device.
     */
    public $Model;

    /**
     * @var string
     * Gets or sets the IANA interface type for the internet connected network adapter.
     */
    public $NetworkType;

    /**
     * @var string
     * Gets or sets the current application screen resolution.
     */
    public $ScreenResolution;

    /**
     * @var string
     * Gets or sets the current display language of the operating system.
     */
    public $Language;

}
