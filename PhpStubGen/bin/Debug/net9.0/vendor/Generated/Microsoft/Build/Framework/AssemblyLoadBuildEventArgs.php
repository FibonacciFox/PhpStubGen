<?php
declare(strict_types=1);

namespace Microsoft\Build\Framework;

/**
 * Stub generated from .NET type Microsoft.Build.Framework.AssemblyLoadBuildEventArgs
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class AssemblyLoadBuildEventArgs extends \Microsoft\Build\Framework\BuildMessageEventArgs
{
    /**
     * @var \Microsoft\Build\Framework\AssemblyLoadingContext
     */
    public $LoadingContext;

    /**
     * @var string
     */
    public $LoadingInitiator;

    /**
     * @var string
     */
    public $AssemblyName;

    /**
     * @var string
     */
    public $AssemblyPath;

    /**
     * @var \System\Guid
     */
    public $MVID;

    /**
     * @var string
     */
    public $AppDomainDescriptor;

    /**
     * @var string
     */
    public $Message;

}
