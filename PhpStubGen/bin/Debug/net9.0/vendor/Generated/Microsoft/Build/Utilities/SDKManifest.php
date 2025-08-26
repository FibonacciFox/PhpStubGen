<?php
declare(strict_types=1);

namespace Microsoft\Build\Utilities;

/**
 * Stub generated from .NET type Microsoft.Build.Utilities.SDKManifest
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Structure to represent the information contained in SDKManifest.xml
 */
class SDKManifest
{
    /**
     * @var \Microsoft\Build\Utilities\MultipleVersionSupport
     * Whatever information regarding support for multiple versions is found in the manifest
     */
    public $SupportsMultipleVersions;

    /**
     * @var string
     * PlatformIdentity if it exists in the appx manifest for this sdk.
     */
    public $PlatformIdentity;

    /**
     * @var string
     * The FrameworkIdentity for the sdk, this may be a single name or a | delimited name
     */
    public $FrameworkIdentity;

    /**
     * @var string
     * Support Prefer32bit found in the sdk manifest
     */
    public $SupportPrefer32Bit;

    /**
     * @var \Microsoft\Build\Utilities\SDKType
     * SDKType found in the sdk manifest
     */
    public $SDKType;

    /**
     * @var string
     * CopyRedistToSubDirectory specifies where the redist files should be copied to relative to the root of the package.
     */
    public $CopyRedistToSubDirectory;

    /**
     * @var string
     * Supported Architectures is a semicolon delimited list of architectures that the SDK supports.
     */
    public $SupportedArchitectures;

    /**
     * @var string
     * DependsOnSDK is a semicolon delimited list of SDK identities that the SDK requires be resolved in order to function.
     */
    public $DependsOnSDK;

    /**
     * @var string
     * ProductFamilyName specifies the product family for the SDK. This is offered up as metadata on the resolved sdkreference and is used to detect sdk conflicts.
     */
    public $ProductFamilyName;

    /**
     * @var string
     * The platform the SDK targets.
     */
    public $TargetPlatform;

    /**
     * @var string
     * Minimum version of the platform the SDK supports.
     */
    public $TargetPlatformMinVersion;

    /**
     * @var string
     * Maximum version of the platform that the SDK supports.
     */
    public $TargetPlatformVersion;

    /**
     * @var string
     * DisplayName found in the sdk manifest
     */
    public $DisplayName;

    /**
     * @var string
     * MinVSVersion found in the sdk manifest
     */
    public $MinVSVersion;

    /**
     * @var string
     * MinOSVersion found in the sdk manifest, defaults to 6.2.1 for framework extension SDKs when manifest does not have this property set
     */
    public $MinOSVersion;

    /**
     * @var string
     * MaxPlatformVersion found in the sdk manifest, defaults to 8.0 for framework extension SDKs when manifest does not have this property set
     */
    public $MaxPlatformVersion;

    /**
     * @var string
     * MaxOSVersionTested found in the sdk manifest, defaults to 6.2.1 for framework extension SDKs when manifest does not have this property set
     */
    public $MaxOSVersionTested;

    /**
     * @var string
     * MoreInfo as found in the sdk manifest
     */
    public $MoreInfo;

    /**
     * @var bool
     * Flag set to true if an exception occurred while reading the manifest
     */
    public $ReadError;

    /**
     * @var string
     * Message from exception thrown while reading manifest
     */
    public $ReadErrorMessage;

}
