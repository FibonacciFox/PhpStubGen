<?php
declare(strict_types=1);

namespace System\ComponentModel;

/**
 * Stub generated from .NET type System.ComponentModel.EnumConverter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class EnumConverter extends \System\ComponentModel\TypeConverter
{
    /**
     * @param \System\ComponentModel\ITypeDescriptorContext $context
     * @param \System\Type $sourceType
     * @return bool
     */
    public function CanConvertFrom($context, $sourceType) {}

    /**
     * @param \System\ComponentModel\ITypeDescriptorContext $context
     * @param \System\Type $destinationType
     * @return bool
     */
    public function CanConvertTo($context, $destinationType) {}

    /**
     * @param \System\ComponentModel\ITypeDescriptorContext $context
     * @param \System\Globalization\CultureInfo $culture
     * @param \System\Object $value
     * @return \System\Object
     */
    public function ConvertFrom($context, $culture, $value) {}

    /**
     * @param \System\ComponentModel\ITypeDescriptorContext $context
     * @param \System\Globalization\CultureInfo $culture
     * @param \System\Object $value
     * @param \System\Type $destinationType
     * @return \System\Object
     */
    public function ConvertTo($context, $culture, $value, $destinationType) {}

    /**
     * @param \System\ComponentModel\ITypeDescriptorContext $context
     * @return \System\ComponentModel\TypeConverter\StandardValuesCollection
     */
    public function GetStandardValues($context) {}

    /**
     * @param \System\ComponentModel\ITypeDescriptorContext $context
     * @return bool
     */
    public function GetStandardValuesExclusive($context) {}

    /**
     * @param \System\ComponentModel\ITypeDescriptorContext $context
     * @return bool
     */
    public function GetStandardValuesSupported($context) {}

    /**
     * @param \System\ComponentModel\ITypeDescriptorContext $context
     * @param \System\Object $value
     * @return bool
     */
    public function IsValid($context, $value) {}

}
