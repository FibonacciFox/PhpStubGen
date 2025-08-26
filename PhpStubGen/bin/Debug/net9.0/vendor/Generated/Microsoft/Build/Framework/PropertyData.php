<?php
declare(strict_types=1);

namespace Microsoft\Build\Framework;

/**
 * Stub generated from .NET type Microsoft.Build.Framework.PropertyData
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Structure defining single MSBuild property instance.
 */
class PropertyData extends \System\ValueType
{
    /**
     * @var string
     * The name of property - e.g. 'TargetFramework'.
     */
    public $Name;

    /**
     * @var string
     * The actual value of property - e.g. 'net9'.
     */
    public $Value;

    /**
     * @method bool Equals(\Microsoft\Build\Framework\PropertyData $other)
     */
    /**
     * @return string
     */
    public function ToString() {}

    /**
     * @return int
     */
    public function GetHashCode() {}

    /**
     * @param \System\Object $obj
     * @return bool
     */
    public function Equals($obj) {}

}
