<?php
declare(strict_types=1);

namespace Avalonia\Metadata;

/**
 * Stub generated from .NET type Avalonia.Metadata.InheritDataTypeFromItemsAttribute
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Instructs the compiler to resolve the compiled bindings data type for the item-specific properties of collection-like controls.
 */
class InheritDataTypeFromItemsAttribute extends \System\Attribute
{
    /**
     * @var string
     * The name of the property whose item type should be used on the target property.
     */
    public $AncestorItemsProperty;

    /**
     * @var \System\Type
     * The ancestor type to be used in a lookup for the . If null, the declaring type of the target property is used.
     */
    public $AncestorType;

}
