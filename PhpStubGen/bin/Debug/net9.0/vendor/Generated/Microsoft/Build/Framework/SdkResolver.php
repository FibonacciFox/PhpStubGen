<?php
declare(strict_types=1);

namespace Microsoft\Build\Framework;

/**
 * Stub generated from .NET type Microsoft.Build.Framework.SdkResolver
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * An abstract interface for classes that can resolve a Software Development Kit (SDK).
 */
abstract class SdkResolver
{
    /**
     * @var string
     * Gets the name of the  to be displayed in build output log.
     */
    public $Name;

    /**
     * @var int
     * Gets the self-described resolution priority order. MSBuild will sort resolvers by this value.
     */
    public $Priority;

    /**
     * Resolves the specified SDK reference.
     * @param \Microsoft\Build\Framework\SdkReference $sdkReference A  containing the referenced SDKs be resolved.
     * @param \Microsoft\Build\Framework\SdkResolverContext $resolverContext Context for resolving the SDK.
     * @param \Microsoft\Build\Framework\SdkResultFactory $factory Factory class to create an
     * @return \Microsoft\Build\Framework\SdkResult An  containing the resolved SDKs or associated error / reason the SDK could not be resolved.  Return  if the resolver is not applicable for a particular .
     */
    public function Resolve($sdkReference, $resolverContext, $factory) {}

}
