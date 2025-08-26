<?php
declare(strict_types=1);

namespace Newtonsoft\Json\Serialization;

/**
 * Stub generated from .NET type Newtonsoft.Json.Serialization.NamingStrategy
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A base class for resolving how property names and dictionary keys are serialized.
 */
abstract class NamingStrategy
{
    /**
     * @var bool
     * A flag indicating whether dictionary keys should be processed. Defaults to false.
     */
    public $ProcessDictionaryKeys;

    /**
     * @var bool
     * A flag indicating whether extension data names should be processed. Defaults to false.
     */
    public $ProcessExtensionDataNames;

    /**
     * @var bool
     * A flag indicating whether explicitly specified property names, e.g. a property name customized with a , should be processed. Defaults to false.
     */
    public $OverrideSpecifiedNames;

    /**
     * Gets the serialized name for a given property name.
     * @param string $name The initial property name.
     * @param bool $hasSpecifiedName A flag indicating whether the property has had a name explicitly specified.
     * @return string The serialized property name.
     */
    public function GetPropertyName($name, $hasSpecifiedName) {}

    /**
     * Gets the serialized name for a given extension data name.
     * @param string $name The initial extension data name.
     * @return string The serialized extension data name.
     */
    public function GetExtensionDataName($name) {}

    /**
     * Gets the serialized key for a given dictionary key.
     * @param string $key The initial dictionary key.
     * @return string The serialized dictionary key.
     */
    public function GetDictionaryKey($key) {}

    /**
     * Hash code calculation
     * @return int
     */
    public function GetHashCode() {}

    /**
     * Object equality implementation
     * @param \System\Object $obj
     * @return bool
     */
    public function Equals($obj) {}

}
