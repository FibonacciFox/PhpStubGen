<?php
declare(strict_types=1);

namespace Microsoft\Build\Framework;

/**
 * Stub generated from .NET type Microsoft.Build.Framework.SdkReference
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a software development kit (SDK) that is referenced in a <Project /> or <Import /> element.
 */
class SdkReference
{
    /**
     * @var string
     * Gets the name of the SDK.
     */
    public $Name;

    /**
     * @var string
     * Gets the version of the SDK.
     */
    public $Version;

    /**
     * @var string
     * Gets the minimum version required. This value is specified by the project to indicate the minimum version of the SDK that is required in order to build. This is useful in order to produce an error message if a name match can be found but no acceptable version could be resolved.
     */
    public $MinimumVersion;

    /**
     * @method bool Equals(\System\Object $obj)
     */
    /**
     * Indicates whether the current object is equal to another object of the same type.
     * @param \Microsoft\Build\Framework\SdkReference $other An object to compare with this object.
     * @return bool if the current object is equal to the  parameter; otherwise, .
     */
    public function Equals($other) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

    /**
     * @return string
     */
    public function ToString() {}

}
