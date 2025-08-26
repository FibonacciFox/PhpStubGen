<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.AssemblyIdentityComparer
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Compares assembly identities. Derived types may implement platform specific unification and portability policies.
 */
class AssemblyIdentityComparer
{
    /**
     * @var \Microsoft\CodeAnalysis\AssemblyIdentityComparer
     */
    public static $Default;

    /**
     * @var \System\StringComparer
     */
    public static $SimpleNameComparer;

    /**
     * @var \System\StringComparer
     */
    public static $CultureComparer;

    /**
     * @method bool ReferenceMatchesDefinition(\Microsoft\CodeAnalysis\AssemblyIdentity $reference, \Microsoft\CodeAnalysis\AssemblyIdentity $definition)
     */
    /**
     * Compares assembly reference name (possibly partial) with definition identity.
     * @param string $referenceDisplayName Partial or full assembly display name.
     * @param \Microsoft\CodeAnalysis\AssemblyIdentity $definition Full assembly display name.
     * @return bool True if the reference name matches the definition identity.
     */
    public function ReferenceMatchesDefinition($referenceDisplayName, $definition) {}

    /**
     * Compares reference assembly identity with definition identity and returns their relationship.
     * @param \Microsoft\CodeAnalysis\AssemblyIdentity $reference Reference identity.
     * @param \Microsoft\CodeAnalysis\AssemblyIdentity $definition Definition identity.
     * @return \Microsoft\CodeAnalysis\AssemblyIdentityComparer\ComparisonResult
     */
    public function Compare($reference, $definition) {}

}
