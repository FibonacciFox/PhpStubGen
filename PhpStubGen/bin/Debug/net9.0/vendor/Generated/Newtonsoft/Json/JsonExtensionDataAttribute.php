<?php
declare(strict_types=1);

namespace Newtonsoft\Json;

/**
 * Stub generated from .NET type Newtonsoft.Json.JsonExtensionDataAttribute
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Instructs the  to deserialize properties with no matching class member into the specified collection and write values during serialization.
 */
class JsonExtensionDataAttribute extends \System\Attribute
{
    /**
     * @var bool
     * Gets or sets a value that indicates whether to write extension data when serializing the object.
     */
    public $WriteData;

    /**
     * @var bool
     * Gets or sets a value that indicates whether to read extension data when deserializing the object.
     */
    public $ReadData;

}
