<?php
declare(strict_types=1);

namespace Microsoft\Build\Framework;

/**
 * Stub generated from .NET type Microsoft.Build.Framework.SdkResolverContext
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Context used by an  to resolve an SDK.
 */
abstract class SdkResolverContext
{
    /**
     * @var bool
     * Gets a value indicating if the resolver is allowed to be interactive.
     */
    public $Interactive;

    /**
     * @var bool
     * Gets a value indicating if the resolver is running in Visual Studio.
     */
    public $IsRunningInVisualStudio;

    /**
     * @var \Microsoft\Build\Framework\SdkLogger
     * Logger to log real-time messages back to MSBuild.
     */
    public $Logger;

    /**
     * @var string
     * Path to the project file being built.
     */
    public $ProjectFilePath;

    /**
     * @var string
     * Path to the solution file being built, if known. May be null.
     */
    public $SolutionFilePath;

    /**
     * @var \System\Version
     * Version of MSBuild currently running.
     */
    public $MSBuildVersion;

    /**
     * @var \System\Object
     * Gets or sets any custom state for current build.  This allows resolvers to maintain state between resolutions. This property is not thread-safe.
     */
    public $State;

}
