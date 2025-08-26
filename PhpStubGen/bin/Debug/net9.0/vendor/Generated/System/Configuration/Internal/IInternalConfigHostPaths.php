<?php
declare(strict_types=1);

namespace System\Configuration\Internal;

/**
 * Stub generated from .NET type System.Configuration.Internal.IInternalConfigHostPaths
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IInternalConfigHostPaths
{
    /**
     * @property bool $HasLocalConfig
     * @property bool $HasRoamingConfig
     * @property bool $IsAppConfigHttp
     */
    /**
     * @return void
     */
    public function RefreshConfigPaths();

}
