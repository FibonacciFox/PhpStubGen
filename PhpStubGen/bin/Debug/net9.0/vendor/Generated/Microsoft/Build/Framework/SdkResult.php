<?php
declare(strict_types=1);

namespace Microsoft\Build\Framework;

/**
 * Stub generated from .NET type Microsoft.Build.Framework.SdkResult
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * An abstract interface class to indicate SDK resolver success or failure.
 */
abstract class SdkResult
{
    /**
     * @var bool
     * Indicates the resolution was successful.
     */
    public $Success;

    /**
     * @var string
     * Resolved path to the SDK.  Null if  == false
     */
    public $Path;

    /**
     * @var string
     * Resolved version of the SDK. Can be null or empty if the resolver did not provide a version (e.g. a path based resolver)  Null if  == false
     */
    public $Version;

    /**
     * @var \Microsoft\Build\Framework\SdkReference
     * The Sdk reference
     */
    public $SdkReference;

}
