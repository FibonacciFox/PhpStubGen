<?php
declare(strict_types=1);

namespace Microsoft\Build\Framework\XamlTypes;

/**
 * Stub generated from .NET type Microsoft.Build.Framework.XamlTypes.DynamicEnumProperty
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the schema of an enumeration property.
 */
class DynamicEnumProperty extends \Microsoft\Build\Framework\XamlTypes\BaseProperty
{
    /**
     * @var string
     * The provider that produces the list of possible values for this property. Must be set.
     */
    public $EnumProvider;

}
