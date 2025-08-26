<?php
declare(strict_types=1);

namespace Microsoft\ApplicationInsights\Extensibility\Implementation;

/**
 * Stub generated from .NET type Microsoft.ApplicationInsights.Extensibility.Implementation.InternalContext
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Encapsulates Internal information.
 */
class InternalContext
{
    /**
     * @var string
     * Gets or sets application insights SDK version.
     */
    public $SdkVersion;

    /**
     * @var string
     * Gets or sets application insights agent version.
     */
    public $AgentVersion;

    /**
     * @var string
     * Gets or sets node name for the billing purposes. Use this filed to override the standard way node names got detected.
     */
    public $NodeName;

}
