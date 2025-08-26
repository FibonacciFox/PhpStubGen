<?php
declare(strict_types=1);

namespace Microsoft\ApplicationInsights\DataContracts;

/**
 * Stub generated from .NET type Microsoft.ApplicationInsights.DataContracts.IJsonWriter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Encapsulates logic for serializing objects to JSON.
 */
interface IJsonWriter
{
    /**
     * Writes opening/left square bracket.
     * @return void
     */
    public function WriteStartArray();

    /**
     * Writes opening/left curly brace.
     * @return void
     */
    public function WriteStartObject();

    /**
     * Writes closing/right square bracket.
     * @return void
     */
    public function WriteEndArray();

    /**
     * Writes closing/right curly brace.
     * @return void
     */
    public function WriteEndObject();

    /**
     * Writes comma.
     * @return void
     */
    public function WriteComma();

    /**
     * Writes a  property.
     * @param string $name
     * @param string $value
     * @return void
     */
    public function WriteProperty($name, $value);

    /**
     * Writes a property name in double quotation marks, followed by a colon.
     * @param string $name
     * @return void
     */
    public function WritePropertyName($name);

    /**
     * Writes  as raw value directly.
     * @param \System\Object $value
     * @return void
     */
    public function WriteRawValue($value);

}
