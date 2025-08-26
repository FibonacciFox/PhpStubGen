<?php
declare(strict_types=1);

namespace Microsoft\Build\Framework\XamlTypes;

/**
 * Stub generated from .NET type Microsoft.Build.Framework.XamlTypes.DataSource
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the location and grouping for a .
 */
class DataSource implements \System\ComponentModel\ISupportInitialize
{
    /**
     * @var string
     * The storage location for this data source.
     */
    public $Persistence;

    /**
     * @var string
     * The storage style for this data source.
     */
    public $PersistenceStyle;

    /**
     * @var string
     * Gets or sets the actual MSBuild property name used to read/write the value of this property. Applicable only to  objects attached to properties.
     */
    public $PersistedName;

    /**
     * @var string
     * The label of the MSBuild property group/item definition group to which a property/item definition metadata belongs to. Default value is the empty string.
     */
    public $Label;

    /**
     * @var string
     * If a  is an item definition metadata or item metadata, this field specified the item type of the item definition or the item, respectively. For common properties this field must not be set.
     */
    public $ItemType;

    /**
     * @var bool
     * Indicates if a property is configuration-dependent as indicated by the presence of a configuration condition attached to the property definition at its persistence location.
     */
    public $HasConfigurationCondition;

    /**
     * @var string
     * The data type of the source.  Generally one of Item, ItemDefinition, Property, or TargetResults (when  is non-empty). Among other things this governs how the data is treated during build.
     */
    public $SourceType;

    /**
     * @var string
     * Gets or sets the semicolon-delimited list of MSBuild targets that must be executed before reading the read-only properties or items described by this .
     */
    public $MSBuildTarget;

    /**
     * @var \Microsoft\Build\Framework\XamlTypes\DefaultValueSourceLocation
     * Gets or sets a value indicating where the default value for this property can be found.
     */
    public $SourceOfDefaultValue;

    /**
     * See ISupportInitialize.
     * @return void
     */
    public function BeginInit() {}

    /**
     * See ISupportInitialize.
     * @return void
     */
    public function EndInit() {}

}
