<?php
declare(strict_types=1);

namespace System\ComponentModel;

/**
 * Stub generated from .NET type System.ComponentModel.TypeConverter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class TypeConverter
{
    /**
     * @method bool CanConvertFrom(\System\ComponentModel\ITypeDescriptorContext $context, \System\Type $sourceType)
     * @method bool CanConvertTo(\System\ComponentModel\ITypeDescriptorContext $context, \System\Type $destinationType)
     * @method \System\Object ConvertFrom(\System\ComponentModel\ITypeDescriptorContext $context, \System\Globalization\CultureInfo $culture, \System\Object $value)
     * @method \System\Object ConvertFromInvariantString(\System\ComponentModel\ITypeDescriptorContext $context, string $text)
     * @method \System\Object ConvertFromString(\System\ComponentModel\ITypeDescriptorContext $context, string $text)
     * @method \System\Object ConvertFromString(\System\ComponentModel\ITypeDescriptorContext $context, \System\Globalization\CultureInfo $culture, string $text)
     * @method \System\Object ConvertTo(\System\ComponentModel\ITypeDescriptorContext $context, \System\Globalization\CultureInfo $culture, \System\Object $value, \System\Type $destinationType)
     * @method string ConvertToInvariantString(\System\ComponentModel\ITypeDescriptorContext $context, \System\Object $value)
     * @method string ConvertToString(\System\ComponentModel\ITypeDescriptorContext $context, \System\Object $value)
     * @method string ConvertToString(\System\ComponentModel\ITypeDescriptorContext $context, \System\Globalization\CultureInfo $culture, \System\Object $value)
     * @method \System\Object CreateInstance(\System\ComponentModel\ITypeDescriptorContext $context, \System\Collections\IDictionary $propertyValues)
     * @method bool GetCreateInstanceSupported(\System\ComponentModel\ITypeDescriptorContext $context)
     * @method \System\ComponentModel\PropertyDescriptorCollection GetProperties(\System\ComponentModel\ITypeDescriptorContext $context, \System\Object $value)
     * @method \System\ComponentModel\PropertyDescriptorCollection GetProperties(\System\ComponentModel\ITypeDescriptorContext $context, \System\Object $value, array $attributes)
     * @method bool GetPropertiesSupported(\System\ComponentModel\ITypeDescriptorContext $context)
     * @method \System\ComponentModel\TypeConverter\StandardValuesCollection GetStandardValues(\System\ComponentModel\ITypeDescriptorContext $context)
     * @method bool GetStandardValuesExclusive(\System\ComponentModel\ITypeDescriptorContext $context)
     * @method bool GetStandardValuesSupported(\System\ComponentModel\ITypeDescriptorContext $context)
     * @method bool IsValid(\System\ComponentModel\ITypeDescriptorContext $context, \System\Object $value)
     */
    /**
     * @param \System\Type $sourceType
     * @return bool
     */
    public function CanConvertFrom($sourceType) {}

    /**
     * @param \System\Type $destinationType
     * @return bool
     */
    public function CanConvertTo($destinationType) {}

    /**
     * @param \System\Object $value
     * @return \System\Object
     */
    public function ConvertFrom($value) {}

    /**
     * @param string $text
     * @return \System\Object
     */
    public function ConvertFromInvariantString($text) {}

    /**
     * @param string $text
     * @return \System\Object
     */
    public function ConvertFromString($text) {}

    /**
     * @param \System\Object $value
     * @param \System\Type $destinationType
     * @return \System\Object
     */
    public function ConvertTo($value, $destinationType) {}

    /**
     * @param \System\Object $value
     * @return string
     */
    public function ConvertToInvariantString($value) {}

    /**
     * @param \System\Object $value
     * @return string
     */
    public function ConvertToString($value) {}

    /**
     * @param \System\Collections\IDictionary $propertyValues
     * @return \System\Object
     */
    public function CreateInstance($propertyValues) {}

    /**
     * @return bool
     */
    public function GetCreateInstanceSupported() {}

    /**
     * @param \System\Object $value
     * @return \System\ComponentModel\PropertyDescriptorCollection
     */
    public function GetProperties($value) {}

    /**
     * @return bool
     */
    public function GetPropertiesSupported() {}

    /**
     * @return \System\Collections\ICollection
     */
    public function GetStandardValues() {}

    /**
     * @return bool
     */
    public function GetStandardValuesExclusive() {}

    /**
     * @return bool
     */
    public function GetStandardValuesSupported() {}

    /**
     * @param \System\Object $value
     * @return bool
     */
    public function IsValid($value) {}

}
