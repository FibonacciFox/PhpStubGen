<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.AssemblyIdentity
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an identity of an assembly as defined by CLI metadata specification.
 */
class AssemblyIdentity
{
    /**
     * @var string
     * The simple name of the assembly.
     */
    public $Name;

    /**
     * @var \System\Version
     * The version of the assembly.
     */
    public $Version;

    /**
     * @var string
     * The culture name of the assembly, or empty if the culture is neutral.
     */
    public $CultureName;

    /**
     * @var \System\Reflection\AssemblyNameFlags
     * The AssemblyNameFlags.
     */
    public $Flags;

    /**
     * @var \System\Reflection\AssemblyContentType
     * Specifies assembly binding model for the assembly definition or reference; that is how assembly references are matched to assembly definitions.
     */
    public $ContentType;

    /**
     * @var bool
     * True if the assembly identity includes full public key.
     */
    public $HasPublicKey;

    /**
     * @var bool
     * True if the assembly identity has a strong name, ie. either a full public key or a token.
     */
    public $IsStrongName;

    /**
     * @var bool
     * Gets the value which specifies if the assembly is retargetable.
     */
    public $IsRetargetable;

    /**
     * @method bool Equals(\System\Object $obj)
     */
    /**
     * Determines whether the specified instance is equal to the current instance.
     * @param \Microsoft\CodeAnalysis\AssemblyIdentity $obj The object to be compared with the current instance.
     * @return bool
     */
    public function Equals($obj) {}

    /**
     * Returns the hash code for the current instance.
     * @return int
     */
    public function GetHashCode() {}

    /**
     * Retrieves assembly definition identity from given runtime assembly.
     * @param \System\Reflection\Assembly $assembly The runtime assembly.
     * @return \Microsoft\CodeAnalysis\AssemblyIdentity Assembly definition identity.
     */
    public static function FromAssemblyDefinition($assembly) {}

    /**
     * Returns the display name of the assembly identity.
     * @param bool $fullKey True if the full public key should be included in the name. Otherwise public key token is used.
     * @return string The display name.
     */
    public function GetDisplayName($fullKey = null) {}

    /**
     * Returns the display name of the current instance.
     * @return string
     */
    public function ToString() {}

}
