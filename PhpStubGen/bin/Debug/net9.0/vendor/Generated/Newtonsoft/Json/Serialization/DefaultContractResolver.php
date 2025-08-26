<?php
declare(strict_types=1);

namespace Newtonsoft\Json\Serialization;

/**
 * Stub generated from .NET type Newtonsoft.Json.Serialization.DefaultContractResolver
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Used by  to resolve a  for a given .
 */
class DefaultContractResolver implements \Newtonsoft\Json\Serialization\IContractResolver
{
    /**
     * @var bool
     * Gets a value indicating whether members are being get and set using dynamic code generation. This value is determined by the runtime permissions available.
     */
    public $DynamicCodeGeneration;

    /**
     * @var \System\Reflection\BindingFlags
     * Gets or sets the default members search flags.
     */
    public $DefaultMembersSearchFlags;

    /**
     * @var bool
     * Gets or sets a value indicating whether compiler generated members should be serialized.
     */
    public $SerializeCompilerGeneratedMembers;

    /**
     * @var bool
     * Gets or sets a value indicating whether to ignore the  interface when serializing and deserializing types.
     */
    public $IgnoreSerializableInterface;

    /**
     * @var bool
     * Gets or sets a value indicating whether to ignore the  attribute when serializing and deserializing types.
     */
    public $IgnoreSerializableAttribute;

    /**
     * @var bool
     * Gets or sets a value indicating whether to ignore IsSpecified members when serializing and deserializing types.
     */
    public $IgnoreIsSpecifiedMembers;

    /**
     * @var bool
     * Gets or sets a value indicating whether to ignore ShouldSerialize members when serializing and deserializing types.
     */
    public $IgnoreShouldSerializeMembers;

    /**
     * @var \Newtonsoft\Json\Serialization\NamingStrategy
     * Gets or sets the naming strategy used to resolve how property names and dictionary keys are serialized.
     */
    public $NamingStrategy;

    /**
     * Resolves the contract for a given type.
     * @param \System\Type $type The type to resolve a contract for.
     * @return \Newtonsoft\Json\Serialization\JsonContract The contract for a given type.
     */
    public function ResolveContract($type) {}

    /**
     * Gets the resolved name of the property.
     * @param string $propertyName Name of the property.
     * @return string Name of the property.
     */
    public function GetResolvedPropertyName($propertyName) {}

}
