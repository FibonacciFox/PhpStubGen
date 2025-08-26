<?php
declare(strict_types=1);

namespace Microsoft\Build\Utilities;

/**
 * Stub generated from .NET type Microsoft.Build.Utilities.AssemblyFoldersExInfo
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Contains information about entries in the AssemblyFoldersEx registry keys.
 */
class AssemblyFoldersExInfo
{
    /**
     * @var \Microsoft\Win32\RegistryHive
     * Registry hive used
     */
    public $Hive;

    /**
     * @var \Microsoft\Win32\RegistryView
     * Registry view used
     */
    public $View;

    /**
     * @var string
     * The registry key to the component
     */
    public $Key;

    /**
     * @var string
     * Folder found at the registry keys default value
     */
    public $DirectoryPath;

    /**
     * @var \System\Version
     * Target framework version for the registry key
     */
    public $TargetFrameworkVersion;

}
