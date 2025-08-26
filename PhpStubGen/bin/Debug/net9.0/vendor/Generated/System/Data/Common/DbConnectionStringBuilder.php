<?php
declare(strict_types=1);

namespace System\Data\Common;

/**
 * Stub generated from .NET type System.Data.Common.DbConnectionStringBuilder
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class DbConnectionStringBuilder implements \System\Collections\IDictionary, \System\ComponentModel\ICustomTypeDescriptor
{
    /**
     * @var bool
     */
    public $BrowsableConnectionString;

    /**
     * @var string
     */
    public $ConnectionString;

    /**
     * @var int
     */
    public $Count;

    /**
     * @var bool
     */
    public $IsReadOnly;

    /**
     * @var bool
     */
    public $IsFixedSize;

    /**
     * @var \System\Collections\ICollection
     */
    public $Keys;

    /**
     * @var \System\Collections\ICollection
     */
    public $Values;

    /**
     * @method void AppendKeyValuePair(\System\Text\StringBuilder $builder, string $keyword, string $value, bool $useOdbcRules)
     */
    /**
     * @param string $keyword
     * @param \System\Object $value
     * @return void
     */
    public function Add($keyword, $value) {}

    /**
     * @param \System\Text\StringBuilder $builder
     * @param string $keyword
     * @param string $value
     * @return void
     */
    public static function AppendKeyValuePair($builder, $keyword, $value) {}

    /**
     * @return void
     */
    public function Clear() {}

    /**
     * @param string $keyword
     * @return bool
     */
    public function ContainsKey($keyword) {}

    /**
     * @param \System\Data\Common\DbConnectionStringBuilder $connectionStringBuilder
     * @return bool
     */
    public function EquivalentTo($connectionStringBuilder) {}

    /**
     * @param string $keyword
     * @return bool
     */
    public function Remove($keyword) {}

    /**
     * @param string $keyword
     * @return bool
     */
    public function ShouldSerialize($keyword) {}

    /**
     * @return string
     */
    public function ToString() {}

    /**
     * @param \System\Object $key
     * @return \System\Object
     */
    public function get_Item($key) {}

    /**
     * @param \System\Object $key
     * @param \System\Object $value
     * @return void
     */
    public function set_Item($key, $value) {}

    /**
     * @return \System\Collections\ICollection
     */
    public function get_Keys() {}

    /**
     * @return \System\Collections\ICollection
     */
    public function get_Values() {}

    /**
     * @param \System\Object $key
     * @return bool
     */
    public function Contains($key) {}

    /**
     * @return bool
     */
    public function get_IsReadOnly() {}

    /**
     * @return bool
     */
    public function get_IsFixedSize() {}

    /**
     * @return \System\Collections\IDictionaryEnumerator
     */
    public function GetEnumerator() {}

    /**
     * @return \System\ComponentModel\AttributeCollection
     */
    public function GetAttributes() {}

    /**
     * @return string
     */
    public function GetClassName() {}

    /**
     * @return string
     */
    public function GetComponentName() {}

    /**
     * @return \System\ComponentModel\TypeConverter
     */
    public function GetConverter() {}

    /**
     * @return \System\ComponentModel\EventDescriptor
     */
    public function GetDefaultEvent() {}

    /**
     * @return \System\ComponentModel\PropertyDescriptor
     */
    public function GetDefaultProperty() {}

    /**
     * @param \System\Type $editorBaseType
     * @return \System\Object
     */
    public function GetEditor($editorBaseType) {}

    /**
     * @return \System\ComponentModel\EventDescriptorCollection
     */
    public function GetEvents() {}

    /**
     * @return \System\ComponentModel\PropertyDescriptorCollection
     */
    public function GetProperties() {}

    /**
     * @param \System\ComponentModel\PropertyDescriptor $pd
     * @return \System\Object
     */
    public function GetPropertyOwner($pd) {}

    /**
     * @return \System\ComponentModel\TypeConverter
     */
    public function GetConverterFromRegisteredType() {}

    /**
     * @return \System\ComponentModel\EventDescriptorCollection
     */
    public function GetEventsFromRegisteredType() {}

    /**
     * @return \System\ComponentModel\PropertyDescriptorCollection
     */
    public function GetPropertiesFromRegisteredType() {}

}
