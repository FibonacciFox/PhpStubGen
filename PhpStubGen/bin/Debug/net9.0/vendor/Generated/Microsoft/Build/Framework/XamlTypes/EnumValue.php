<?php
declare(strict_types=1);

namespace Microsoft\Build\Framework\XamlTypes;

/**
 * Stub generated from .NET type Microsoft.Build.Framework.XamlTypes.EnumValue
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an admissible value of an .
 */
class EnumValue
{
    /**
     * @var string
     * The name of this .
     */
    public $Name;

    /**
     * @var string
     * The name that could be used by a prospective UI client to display this .
     */
    public $DisplayName;

    /**
     * @var string
     * Description of this  for use by a prospective UI client.
     */
    public $Description;

    /**
     * @var string
     * Help information for this .
     */
    public $HelpString;

    /**
     * @var string
     * The switch representation of this property for the case when the parent  represents a tool parameter.
     */
    public $Switch;

    /**
     * @var string
     * The prefix for the switch representation of this value for the case when the parent  represents a tool parameter.
     */
    public $SwitchPrefix;

    /**
     * @var bool
     * Tells if this  is the default value for the associated .
     */
    public $IsDefault;

}
