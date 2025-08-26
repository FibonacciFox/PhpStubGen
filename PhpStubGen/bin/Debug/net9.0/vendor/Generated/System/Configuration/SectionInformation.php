<?php
declare(strict_types=1);

namespace System\Configuration;

/**
 * Stub generated from .NET type System.Configuration.SectionInformation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Contains metadata about an individual section within the configuration hierarchy. This class cannot be inherited.
 */
class SectionInformation
{
    /**
     * @var string
     * Gets the name of the associated configuration section.
     */
    public $SectionName;

    /**
     * @var string
     * Gets the name of the associated configuration section.
     */
    public $Name;

    /**
     * @var \System\Configuration\ConfigurationAllowDefinition
     * Gets or sets a value that indicates where in the configuration file hierarchy the associated configuration section can be defined.
     */
    public $AllowDefinition;

    /**
     * @var \System\Configuration\ConfigurationAllowExeDefinition
     * Gets or sets a value that indicates where in the configuration file hierarchy the associated configuration section can be declared.
     */
    public $AllowExeDefinition;

    /**
     * @var \System\Configuration\OverrideMode
     * Gets or sets a value that specifies the default override behavior of a configuration section by child configuration files.
     */
    public $OverrideModeDefault;

    /**
     * @var bool
     * Gets or sets a value that indicates whether the configuration section allows the  attribute.
     */
    public $AllowLocation;

    /**
     * @var bool
     * Gets or sets a value that indicates whether the associated configuration section can be overridden by lower-level configuration files.
     */
    public $AllowOverride;

    /**
     * @var \System\Configuration\OverrideMode
     * Gets or sets the  enumeration value that specifies whether the associated configuration section can be overridden by child configuration files.
     */
    public $OverrideMode;

    /**
     * @var \System\Configuration\OverrideMode
     * Gets the override behavior of a configuration section that is in turn based on whether child configuration files can lock the configuration section.
     */
    public $OverrideModeEffective;

    /**
     * @var string
     * Gets or sets the name of the include file in which the associated configuration section is defined, if such a file exists.
     */
    public $ConfigSource;

    /**
     * @var bool
     * Gets or sets a value that indicates whether the settings that are specified in the associated configuration section are inherited by applications that reside in a subdirectory of the relevant application.
     */
    public $InheritInChildApplications;

    /**
     * @var bool
     * Gets a value that indicates whether the associated configuration section is declared in the configuration file.
     */
    public $IsDeclared;

    /**
     * @var bool
     * Gets a value that indicates whether the configuration section must be declared in the configuration file.
     */
    public $IsDeclarationRequired;

    /**
     * @var bool
     * Gets a value that indicates whether the associated configuration section is locked.
     */
    public $IsLocked;

    /**
     * @var bool
     * Gets a value that indicates whether the associated configuration section is protected.
     */
    public $IsProtected;

    /**
     * @var \System\Configuration\ProtectedConfigurationProvider
     * Gets the protected configuration provider for the associated configuration section.
     */
    public $ProtectionProvider;

    /**
     * @var bool
     * Gets or sets a value that specifies whether a change in an external configuration include file requires an application restart.
     */
    public $RestartOnExternalChanges;

    /**
     * @var bool
     * Gets a value that indicates whether the associated configuration section requires access permissions.
     */
    public $RequirePermission;

    /**
     * @var string
     * Gets or sets the section class name.
     */
    public $Type;

    /**
     * @var bool
     * Gets or sets a value that indicates whether the associated configuration section will be saved even if it has not been modified.
     */
    public $ForceSave;

    /**
     * @method void ForceDeclaration(bool $force)
     */
    /**
     * Forces the associated configuration section to appear in the configuration file.
     * @return void
     */
    public function ForceDeclaration() {}

    /**
     * Marks a configuration section for protection.
     * @param string $protectionProvider The name of the protection provider to use.
     * @return void
     */
    public function ProtectSection($protectionProvider) {}

    /**
     * Removes the protected configuration encryption from the associated configuration section.
     * @return void
     */
    public function UnprotectSection() {}

    /**
     * Gets the configuration section that contains the configuration section associated with this object.
     * @return \System\Configuration\ConfigurationSection The configuration section that contains the  that is associated with this  object.
     */
    public function GetParentSection() {}

    /**
     * Returns an XML node object that represents the associated configuration-section object.
     * @return string The XML representation for this configuration section.
     */
    public function GetRawXml() {}

    /**
     * Sets the object to an XML representation of the associated configuration section within the configuration file.
     * @param string $rawXml The XML to use.
     * @return void
     */
    public function SetRawXml($rawXml) {}

    /**
     * Causes the associated configuration section to inherit all its values from the parent section.
     * @return void
     */
    public function RevertToParent() {}

}
