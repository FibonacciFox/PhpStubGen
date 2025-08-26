<?php
declare(strict_types=1);

namespace System\Configuration;

/**
 * Stub generated from .NET type System.Configuration.ConfigurationConverterBase
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The base class for the configuration converter types.
 */
abstract class ConfigurationConverterBase extends \System\ComponentModel\TypeConverter
{
    /**
     * Determines whether the conversion is allowed.
     * @param \System\ComponentModel\ITypeDescriptorContext $ctx The  object used for type conversion.
     * @param \System\Type $type The type to convert to.
     * @return bool if the conversion is allowed; otherwise, .
     */
    public function CanConvertTo($ctx, $type) {}

    /**
     * Determines whether the conversion is allowed.
     * @param \System\ComponentModel\ITypeDescriptorContext $ctx The  object used for type conversions.
     * @param \System\Type $type The  to convert from.
     * @return bool if the conversion is allowed; otherwise, .
     */
    public function CanConvertFrom($ctx, $type) {}

}
