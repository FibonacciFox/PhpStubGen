<?php
declare(strict_types=1);

namespace Microsoft\Build\Framework\XamlTypes;

/**
 * Stub generated from .NET type Microsoft.Build.Framework.XamlTypes.BaseProperty
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a  property.
 */
abstract class BaseProperty implements \System\ComponentModel\ISupportInitialize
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
     * The keyword that is used to open the help page for this property.
     */
    public $F1Keyword;

    /**
     * @var string
     * The URL of the help page for this property that will be opened when the user hits F1.
     */
    public $HelpUrl;

    /**
     * @var string
     * The help file to use when the user hits F1. Must specify  along with this.
     */
    public $HelpFile;

    /**
     * @var int
     * The help context to use when the user hits F1. Must specify  along with this.
     */
    public $HelpContext;

    /**
     * @var string
     * The name of the category to which this property belongs to.
     */
    public $Category;

    /**
     * @var string
     * The sub category to which this property belongs to.
     */
    public $Subcategory;

    /**
     * @var bool
     * Tells if this property is a read-only property.
     */
    public $ReadOnly;

    /**
     * @var bool
     * A value indicating whether this property allows multiple values to be supplied/selected simultaneously.
     */
    public $MultipleValuesAllowed;

    /**
     * @var string
     * The switch representation of this property for the case when this property represents a tool parameter.
     */
    public $Switch;

    /**
     * @var string
     * The prefix for the switch representation of this property for the case when this property represents a tool parameter.
     */
    public $SwitchPrefix;

    /**
     * @var string
     * The token used to separate a switch from its value.
     */
    public $Separator;

    /**
     * @var bool
     * A hint to the UI client telling it whether to display this property or not.
     */
    public $Visible;

    /**
     * @var bool
     * A hint to the command line constructor whether to include this property in the command line or not.
     */
    public $IncludeInCommandLine;

    /**
     * @var bool
     * Indicates whether this property is required to have a value set.
     */
    public $IsRequired;

    /**
     * @var string
     * Specifies the default value for this property.
     */
    public $Default;

    /**
     * @var \Microsoft\Build\Framework\XamlTypes\DataSource
     * The data source where the current value of this property is stored.
     */
    public $DataSource;

    /**
     * @var \Microsoft\Build\Framework\XamlTypes\Rule
     * The  containing this .
     */
    public $ContainingRule;

    /**
     * See ISupportInitialize.
     * @return void
     */
    public function BeginInit() {}

    /**
     * See ISupportInitialize.
     * @return void
     */
    public function EndInit() {}

}
