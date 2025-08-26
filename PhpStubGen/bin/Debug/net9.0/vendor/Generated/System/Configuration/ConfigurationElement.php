<?php
declare(strict_types=1);

namespace System\Configuration;

/**
 * Stub generated from .NET type System.Configuration.ConfigurationElement
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a configuration element within a configuration file.
 */
abstract class ConfigurationElement
{
    /**
     * @var \System\Configuration\ConfigurationLockCollection
     * Gets the collection of locked attributes.
     */
    public $LockAttributes;

    /**
     * @var \System\Configuration\ConfigurationLockCollection
     * Gets the collection of locked attributes.
     */
    public $LockAllAttributesExcept;

    /**
     * @var \System\Configuration\ConfigurationLockCollection
     * Gets the collection of locked elements.
     */
    public $LockElements;

    /**
     * @var \System\Configuration\ConfigurationLockCollection
     * Gets the collection of locked elements.
     */
    public $LockAllElementsExcept;

    /**
     * @var bool
     * Gets or sets a value indicating whether the element is locked.
     */
    public $LockItem;

    /**
     * @var \System\Configuration\ElementInformation
     * Gets an  object that contains the non-customizable information and functionality of the  object.
     */
    public $ElementInformation;

    /**
     * @var \System\Configuration\Configuration
     * Gets a reference to the top-level  instance that represents the configuration hierarchy that the current  instance belongs to.
     */
    public $CurrentConfiguration;

    /**
     * Gets a value indicating whether the  object is read-only.
     * @return bool if the  object is read-only; otherwise, .
     */
    public function IsReadOnly() {}

    /**
     * Compares the current  instance to the specified object.
     * @param \System\Object $compareTo The object to compare with.
     * @return bool if the object to compare with is equal to the current  instance; otherwise, . The default is .
     */
    public function Equals($compareTo) {}

    /**
     * Gets a unique value representing the current  instance.
     * @return int A unique value representing the current  instance.
     */
    public function GetHashCode() {}

}
