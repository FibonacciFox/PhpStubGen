<?php
declare(strict_types=1);

namespace System\Configuration;

/**
 * Stub generated from .NET type System.Configuration.ConfigurationSectionGroup
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a group of related sections within a configuration file.
 */
class ConfigurationSectionGroup
{
    /**
     * @var bool
     * Gets a value that indicates whether this  object is declared.
     */
    public $IsDeclared;

    /**
     * @var bool
     * Gets a value that indicates whether this  object declaration is required.
     */
    public $IsDeclarationRequired;

    /**
     * @var string
     * Gets the section group name associated with this .
     */
    public $SectionGroupName;

    /**
     * @var string
     * Gets the name property of this  object.
     */
    public $Name;

    /**
     * @var string
     * Gets or sets the type for this  object.
     */
    public $Type;

    /**
     * @var \System\Configuration\ConfigurationSectionCollection
     * Gets a  object that contains all of  objects within this  object.
     */
    public $Sections;

    /**
     * @var \System\Configuration\ConfigurationSectionGroupCollection
     * Gets a  object that contains all the  objects that are children of this  object.
     */
    public $SectionGroups;

    /**
     * @method void ForceDeclaration(bool $force)
     */
    /**
     * Forces the declaration for this  object.
     * @return void
     */
    public function ForceDeclaration() {}

}
