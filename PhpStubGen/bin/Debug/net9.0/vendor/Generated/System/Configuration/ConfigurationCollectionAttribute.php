<?php
declare(strict_types=1);

namespace System\Configuration;

/**
 * Stub generated from .NET type System.Configuration.ConfigurationCollectionAttribute
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Declaratively instructs .NET to create an instance of a configuration element collection. This class cannot be inherited.
 */
class ConfigurationCollectionAttribute extends \System\Attribute
{
    /**
     * @var \System\Type
     * Gets the type of the collection element.
     */
    public $ItemType;

    /**
     * @var string
     * Gets or sets the name of the  configuration element.
     */
    public $AddItemName;

    /**
     * @var string
     * Gets or sets the name for the  configuration element.
     */
    public $RemoveItemName;

    /**
     * @var string
     * Gets or sets the name for the  configuration element.
     */
    public $ClearItemsName;

    /**
     * @var \System\Configuration\ConfigurationElementCollectionType
     * Gets or sets the type of the  attribute.
     */
    public $CollectionType;

}
