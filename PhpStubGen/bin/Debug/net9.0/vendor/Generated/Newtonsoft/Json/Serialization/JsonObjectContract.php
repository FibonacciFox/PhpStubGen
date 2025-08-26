<?php
declare(strict_types=1);

namespace Newtonsoft\Json\Serialization;

/**
 * Stub generated from .NET type Newtonsoft.Json.Serialization.JsonObjectContract
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Contract details for a  used by the .
 */
class JsonObjectContract extends \Newtonsoft\Json\Serialization\JsonContainerContract
{
    /**
     * @var \Newtonsoft\Json\MemberSerialization
     * Gets or sets the object member serialization.
     */
    public $MemberSerialization;

    /**
     * @var \Newtonsoft\Json\Serialization\JsonPropertyCollection
     * Gets the object's properties.
     */
    public $Properties;

    /**
     * @var \Newtonsoft\Json\Serialization\JsonPropertyCollection
     * Gets a collection of  instances that define the parameters used with .
     */
    public $CreatorParameters;

    /**
     * @var \Newtonsoft\Json\Serialization\ExtensionDataSetter
     * Gets or sets the extension data setter.
     */
    public $ExtensionDataSetter;

    /**
     * @var \Newtonsoft\Json\Serialization\ExtensionDataGetter
     * Gets or sets the extension data getter.
     */
    public $ExtensionDataGetter;

    /**
     * @var \System\Type
     * Gets or sets the extension data value type.
     */
    public $ExtensionDataValueType;

}
