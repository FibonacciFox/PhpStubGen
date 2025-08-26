<?php
declare(strict_types=1);

namespace System\Reflection\Metadata;

/**
 * Stub generated from .NET type System.Reflection.Metadata.AssemblyNameInfo
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class AssemblyNameInfo
{
    /**
     * @var string
     */
    public $Name;

    /**
     * @var \System\Version
     */
    public $Version;

    /**
     * @var string
     */
    public $CultureName;

    /**
     * @var \System\Reflection\AssemblyNameFlags
     */
    public $Flags;

    /**
     * @var string
     */
    public $FullName;

    /**
     * @return \System\Reflection\AssemblyName
     */
    public function ToAssemblyName() {}

}
