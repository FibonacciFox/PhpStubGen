<?php
declare(strict_types=1);

namespace Microsoft\VisualStudio\Setup\Configuration;

/**
 * Stub generated from .NET type Microsoft.VisualStudio.Setup.Configuration.ISetupInstance
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface ISetupInstance
{
    /**
     * @return string
     */
    public function GetInstallationPath();

    /**
     * @return string
     */
    public function GetInstallationVersion();

    /**
     * @param int $lcid
     * @return string
     */
    public function GetDisplayName($lcid = null);

}
