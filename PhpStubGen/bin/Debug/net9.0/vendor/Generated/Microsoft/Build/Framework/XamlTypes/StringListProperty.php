<?php
declare(strict_types=1);

namespace Microsoft\Build\Framework\XamlTypes;

/**
 * Stub generated from .NET type Microsoft.Build.Framework.XamlTypes.StringListProperty
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the schema of a list-of-strings property.
 */
class StringListProperty extends \Microsoft\Build\Framework\XamlTypes\BaseProperty
{
    /**
     * @var string
     * The separator to use in delineating individual values of this string list property
     */
    public $CommandLineValueSeparator;

    /**
     * @var string
     * Please don't use. This is planned to be deprecated.
     */
    public $RendererValueSeparator;

    /**
     * @var string
     * Qualifies this string property to give it a more specific classification.
     */
    public $Subtype;

}
