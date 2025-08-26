<?php
declare(strict_types=1);

namespace System\Configuration;

/**
 * Stub generated from .NET type System.Configuration.ElementInformation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Contains meta-information about an individual element within the configuration. This class cannot be inherited.
 */
class ElementInformation
{
    /**
     * @var \System\Configuration\PropertyInformationCollection
     * Gets a  collection of the properties in the associated  object.
     */
    public $Properties;

    /**
     * @var bool
     * Gets a value indicating whether the associated  object is in the configuration file.
     */
    public $IsPresent;

    /**
     * @var bool
     * Gets a value that indicates whether the associated  object cannot be modified.
     */
    public $IsLocked;

    /**
     * @var bool
     * Gets a value indicating whether the associated  object is a  collection.
     */
    public $IsCollection;

    /**
     * @var string
     * Gets the source file where the associated  object originated.
     */
    public $Source;

    /**
     * @var int
     * Gets the line number in the configuration file where the associated  object is defined.
     */
    public $LineNumber;

    /**
     * @var \System\Type
     * Gets the type of the associated  object.
     */
    public $Type;

    /**
     * @var \System\Configuration\ConfigurationValidatorBase
     * Gets the object used to validate the associated  object.
     */
    public $Validator;

    /**
     * @var \System\Collections\ICollection
     * Gets the errors for the associated element and subelements.
     */
    public $Errors;

}
