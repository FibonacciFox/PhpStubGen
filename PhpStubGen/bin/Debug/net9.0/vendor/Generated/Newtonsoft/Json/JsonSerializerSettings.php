<?php
declare(strict_types=1);

namespace Newtonsoft\Json;

/**
 * Stub generated from .NET type Newtonsoft.Json.JsonSerializerSettings
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Specifies the settings on a  object.
 */
class JsonSerializerSettings
{
    /**
     * @var \Newtonsoft\Json\ReferenceLoopHandling
     * Gets or sets how reference loops (e.g. a class referencing itself) are handled. The default value is .
     */
    public $ReferenceLoopHandling;

    /**
     * @var \Newtonsoft\Json\MissingMemberHandling
     * Gets or sets how missing members (e.g. JSON contains a property that isn't a member on the object) are handled during deserialization. The default value is .
     */
    public $MissingMemberHandling;

    /**
     * @var \Newtonsoft\Json\ObjectCreationHandling
     * Gets or sets how objects are created during deserialization. The default value is .
     */
    public $ObjectCreationHandling;

    /**
     * @var \Newtonsoft\Json\NullValueHandling
     * Gets or sets how null values are handled during serialization and deserialization. The default value is .
     */
    public $NullValueHandling;

    /**
     * @var \Newtonsoft\Json\DefaultValueHandling
     * Gets or sets how default values are handled during serialization and deserialization. The default value is .
     */
    public $DefaultValueHandling;

    /**
     * @var \Newtonsoft\Json\PreserveReferencesHandling
     * Gets or sets how object references are preserved by the serializer. The default value is .
     */
    public $PreserveReferencesHandling;

    /**
     * @var \Newtonsoft\Json\TypeNameHandling
     * Gets or sets how type name writing and reading is handled by the serializer. The default value is .
     */
    public $TypeNameHandling;

    /**
     * @var \Newtonsoft\Json\MetadataPropertyHandling
     * Gets or sets how metadata properties are used during deserialization. The default value is .
     */
    public $MetadataPropertyHandling;

    /**
     * @var \System\Runtime\Serialization\Formatters\FormatterAssemblyStyle
     * Gets or sets how a type name assembly is written and resolved by the serializer. The default value is .
     */
    public $TypeNameAssemblyFormat;

    /**
     * @var \Newtonsoft\Json\TypeNameAssemblyFormatHandling
     * Gets or sets how a type name assembly is written and resolved by the serializer. The default value is .
     */
    public $TypeNameAssemblyFormatHandling;

    /**
     * @var \Newtonsoft\Json\ConstructorHandling
     * Gets or sets how constructors are used during deserialization. The default value is .
     */
    public $ConstructorHandling;

    /**
     * @var \Newtonsoft\Json\Serialization\IContractResolver
     * Gets or sets the contract resolver used by the serializer when serializing .NET objects to JSON and vice versa.
     */
    public $ContractResolver;

    /**
     * @var \System\Collections\IEqualityComparer
     * Gets or sets the equality comparer used by the serializer when comparing references.
     */
    public $EqualityComparer;

    /**
     * @var \Newtonsoft\Json\Serialization\IReferenceResolver
     * Gets or sets the  used by the serializer when resolving references.
     */
    public $ReferenceResolver;

    /**
     * @var \Newtonsoft\Json\Serialization\ITraceWriter
     * Gets or sets the  used by the serializer when writing trace messages.
     */
    public $TraceWriter;

    /**
     * @var \System\Runtime\Serialization\SerializationBinder
     * Gets or sets the  used by the serializer when resolving type names.
     */
    public $Binder;

    /**
     * @var \Newtonsoft\Json\Serialization\ISerializationBinder
     * Gets or sets the  used by the serializer when resolving type names.
     */
    public $SerializationBinder;

    /**
     * @var \System\Runtime\Serialization\StreamingContext
     * Gets or sets the  used by the serializer when invoking serialization callback methods.
     */
    public $Context;

    /**
     * @var string
     * Gets or sets how  and  values are formatted when writing JSON text, and the expected date format when reading JSON text. The default value is "yyyy'-'MM'-'dd'T'HH':'mm':'ss.FFFFFFFK".
     */
    public $DateFormatString;

    /**
     * @var \Newtonsoft\Json\Formatting
     * Indicates how JSON text output is formatted. The default value is .
     */
    public $Formatting;

    /**
     * @var \Newtonsoft\Json\DateFormatHandling
     * Gets or sets how dates are written to JSON text. The default value is .
     */
    public $DateFormatHandling;

    /**
     * @var \Newtonsoft\Json\DateTimeZoneHandling
     * Gets or sets how  time zones are handled during serialization and deserialization. The default value is .
     */
    public $DateTimeZoneHandling;

    /**
     * @var \Newtonsoft\Json\DateParseHandling
     * Gets or sets how date formatted strings, e.g. "\/Date(1198908717056)\/" and "2012-03-21T05:40Z", are parsed when reading JSON. The default value is .
     */
    public $DateParseHandling;

    /**
     * @var \Newtonsoft\Json\FloatFormatHandling
     * Gets or sets how special floating point numbers, e.g. , and , are written as JSON. The default value is .
     */
    public $FloatFormatHandling;

    /**
     * @var \Newtonsoft\Json\FloatParseHandling
     * Gets or sets how floating point numbers, e.g. 1.0 and 9.9, are parsed when reading JSON text. The default value is .
     */
    public $FloatParseHandling;

    /**
     * @var \Newtonsoft\Json\StringEscapeHandling
     * Gets or sets how strings are escaped when writing JSON text. The default value is .
     */
    public $StringEscapeHandling;

    /**
     * @var \System\Globalization\CultureInfo
     * Gets or sets the culture used when reading JSON. The default value is .
     */
    public $Culture;

    /**
     * @var bool
     * Gets a value indicating whether there will be a check for additional content after deserializing an object. The default value is false.
     */
    public $CheckAdditionalContent;

}
