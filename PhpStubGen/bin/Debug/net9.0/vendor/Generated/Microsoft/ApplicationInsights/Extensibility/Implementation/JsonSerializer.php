<?php
declare(strict_types=1);

namespace Microsoft\ApplicationInsights\Extensibility\Implementation;

/**
 * Stub generated from .NET type Microsoft.ApplicationInsights.Extensibility.Implementation.JsonSerializer
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Serializes and compress the telemetry items into a JSON string. Compression will be done using GZIP, for Windows Phone 8 compression will be disabled because there is API support for it.
 */
abstract class JsonSerializer
{
    /**
     * @var string
     * Gets the compression type used by the serializer.
     */
    public static $CompressionType;

    /**
     * @var string
     * Gets the content type used by the serializer.
     */
    public static $ContentType;

    /**
     * Converts serialized telemetry items to a byte array.
     * @param string $telemetryItems Serialized telemetry items.
     * @param bool $compress Should serialization also perform compression.
     * @return array The compressed and serialized telemetry items.
     */
    public static function ConvertToByteArray($telemetryItems, $compress = null) {}

    /**
     * Deserializes and decompress the telemetry items into a JSON string.
     * @param array $telemetryItemsData Serialized telemetry items.
     * @param bool $compress Should deserialization also perform decompression.
     * @return string Telemetry items serialized as a string.
     */
    public static function Deserialize($telemetryItemsData, $compress = null) {}

}
