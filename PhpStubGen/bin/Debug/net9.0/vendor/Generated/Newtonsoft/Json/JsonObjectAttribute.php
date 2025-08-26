<?php
declare(strict_types=1);

namespace Newtonsoft\Json;

/**
 * Stub generated from .NET type Newtonsoft.Json.JsonObjectAttribute
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Instructs the  how to serialize the object.
 */
class JsonObjectAttribute extends \Newtonsoft\Json\JsonContainerAttribute
{
    /**
     * @var \Newtonsoft\Json\MemberSerialization
     * Gets or sets the member serialization.
     */
    public $MemberSerialization;

    /**
     * @var \Newtonsoft\Json\MissingMemberHandling
     * Gets or sets the missing member handling used when deserializing this object.
     */
    public $MissingMemberHandling;

    /**
     * @var \Newtonsoft\Json\NullValueHandling
     * Gets or sets how the object's properties with null values are handled during serialization and deserialization.
     */
    public $ItemNullValueHandling;

    /**
     * @var \Newtonsoft\Json\Required
     * Gets or sets a value that indicates whether the object's properties are required.
     */
    public $ItemRequired;

}
