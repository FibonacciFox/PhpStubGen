<?php
declare(strict_types=1);

namespace Microsoft\Build\Utilities;

/**
 * Stub generated from .NET type Microsoft.Build.Utilities.TargetPlatformSDK
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Structure to represent a target platform sdk
 */
class TargetPlatformSDK
{
    /**
     * @var \System\Version
     * Min Visual Studio version from manifest
     */
    public $MinVSVersion;

    /**
     * @var \System\Version
     * Min OS version from manifest
     */
    public $MinOSVersion;

    /**
     * @var string
     * Target platform identifier
     */
    public $TargetPlatformIdentifier;

    /**
     * @var \System\Version
     * Target platform version
     */
    public $TargetPlatformVersion;

    /**
     * @var string
     * Path to target platform sdk if it exists, it may not if there is no target platform is installed
     */
    public $Path;

    /**
     * @var string
     * The SDK's display name, or null if one is not defined.
     */
    public $DisplayName;

    /**
     * @method bool Equals(\Microsoft\Build\Utilities\TargetPlatformSDK $other)
     */
    /**
     * Override GetHashCode
     * @return int
     */
    public function GetHashCode() {}

    /**
     * Override equals
     * @param \System\Object $obj
     * @return bool
     */
    public function Equals($obj) {}

    /**
     * Returns true if this SDK supports the given platform, or false otherwise.
     * @param string $targetPlatformIdentifier
     * @param string $targetPlatformVersion
     * @return bool
     */
    public function ContainsPlatform($targetPlatformIdentifier, $targetPlatformVersion) {}

}
