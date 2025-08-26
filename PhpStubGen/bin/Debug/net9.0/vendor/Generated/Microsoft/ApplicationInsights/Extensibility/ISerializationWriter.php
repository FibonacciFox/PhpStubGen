<?php
declare(strict_types=1);

namespace Microsoft\ApplicationInsights\Extensibility;

/**
 * Stub generated from .NET type Microsoft.ApplicationInsights.Extensibility.ISerializationWriter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The interface for defining writers capable of serializing data into various formats.
 */
interface ISerializationWriter
{
    /**
     * Writes value ISerializableWithWriter field
     * @param \Microsoft\ApplicationInsights\Extensibility\ISerializableWithWriter $value
     * @return void
     */
    public function WriteProperty($value);

    /**
     * Marks beginning of a complex object.
     * @return void
     */
    public function WriteStartObject();

    /**
     * Marks ending of a complex object.
     * @return void
     */
    public function WriteEndObject();

    /**
     * @method void WriteProperty(string $name, string $value)
     * @method void WriteProperty(string $name, \Microsoft\ApplicationInsights\Extensibility\ISerializableWithWriter $value)
     * @method void WriteStartObject(string $name)
     */
}
