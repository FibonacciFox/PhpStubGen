<?php
declare(strict_types=1);

namespace System\Configuration;

/**
 * Stub generated from .NET type System.Configuration.Configuration
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a configuration file that is applicable to a particular computer, application, or resource. This class cannot be inherited.
 */
class Configuration
{
    /**
     * @var \System\Configuration\AppSettingsSection
     * Gets the  object configuration section that applies to this  object.
     */
    public $AppSettings;

    /**
     * @var \System\Configuration\ConnectionStringsSection
     * Gets a  configuration-section object that applies to this  object.
     */
    public $ConnectionStrings;

    /**
     * @var string
     * Gets the physical path to the configuration file represented by this  object.
     */
    public $FilePath;

    /**
     * @var bool
     * Gets a value that indicates whether a file exists for the resource represented by this  object.
     */
    public $HasFile;

    /**
     * @var \System\Configuration\ConfigurationLocationCollection
     * Gets the locations defined within this  object.
     */
    public $Locations;

    /**
     * @var \System\Configuration\ContextInformation
     * Gets the  object for the  object.
     */
    public $EvaluationContext;

    /**
     * @var \System\Configuration\ConfigurationSectionGroup
     * Gets the root  for this  object.
     */
    public $RootSectionGroup;

    /**
     * @var \System\Configuration\ConfigurationSectionCollection
     * Gets a collection of the sections defined by this  object.
     */
    public $Sections;

    /**
     * @var \System\Configuration\ConfigurationSectionGroupCollection
     * Gets a collection of the section groups defined by this configuration.
     */
    public $SectionGroups;

    /**
     * @var bool
     * Gets or sets a value indicating whether the configuration file has an XML namespace.
     */
    public $NamespaceDeclared;

    /**
     * @var \System\Runtime\Versioning\FrameworkName
     * Gets or sets the targeted version of .NET when a version earlier than the current one is targeted.
     */
    public $TargetFramework;

    /**
     * @method void Save(\System\Configuration\ConfigurationSaveMode $saveMode)
     * @method void Save(\System\Configuration\ConfigurationSaveMode $saveMode, bool $forceSaveAll)
     * @method void SaveAs(string $filename, \System\Configuration\ConfigurationSaveMode $saveMode)
     * @method void SaveAs(string $filename, \System\Configuration\ConfigurationSaveMode $saveMode, bool $forceSaveAll)
     */
    /**
     * Returns the specified  object.
     * @param string $sectionName The path to the section to be returned.
     * @return \System\Configuration\ConfigurationSection The specified  object, or  if the requested section does not exist.
     */
    public function GetSection($sectionName) {}

    /**
     * Gets the specified  object.
     * @param string $sectionGroupName The path name of the  to return.
     * @return \System\Configuration\ConfigurationSectionGroup The  specified, or  if the requested section group does not exist.
     */
    public function GetSectionGroup($sectionGroupName) {}

    /**
     * Writes the configuration settings contained within this  object to the current XML configuration file.
     * @return void
     */
    public function Save() {}

    /**
     * Writes the configuration settings contained within this  object to the specified XML configuration file.
     * @param string $filename The path and file name to save the configuration file to.
     * @return void
     */
    public function SaveAs($filename) {}

}
