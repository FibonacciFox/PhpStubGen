<?php
declare(strict_types=1);

namespace Microsoft\Build\Framework\XamlTypes;

/**
 * Stub generated from .NET type Microsoft.Build.Framework.XamlTypes.Rule
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Used to represent the schema information for a Tool, a Custom Build Rule, a PropertyPage, etc.
 */
class Rule extends \Microsoft\Build\Framework\XamlTypes\RuleSchema implements \System\ComponentModel\ISupportInitialize, \Microsoft\Build\Framework\XamlTypes\IProjectSchemaNode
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
     * The name of the tool executable when this rule represents a tool.
     */
    public $ToolName;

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
     * The prefix to use for all property switches in this  for the case when this property  represent a tool.
     */
    public $SwitchPrefix;

    /**
     * @var string
     * The token used to separate a property switch from its value.
     */
    public $Separator;

    /**
     * @var string
     * The UI renderer template used to display this Rule.
     */
    public $PageTemplate;

    /**
     * @var \Microsoft\Build\Framework\XamlTypes\DataSource
     * The  for all the properties in this . This is overriden by any data source defined locally for a property.
     */
    public $DataSource;

    /**
     * @var int
     * This is a suggestion to a prospective UI client on the relative location of this  compared to all other Rules in the system.
     */
    public $Order;

    /**
     * @var bool
     * This is used to specify whether multiple files need to be batched on one command line invocation.
     */
    public $SupportsFileBatching;

    /**
     * @var bool
     * Indicates whether to hide the command line category or not. Default value is true.
     */
    public $ShowOnlyRuleProperties;

    /**
     * @var string
     * When this  represents a Build Customization, this field represents the file extension to associate.
     */
    public $FileExtension;

    /**
     * @var string
     * When this  represents a Build Customization, this field represents the message to be displayed before executing a Build Customization during the build.
     */
    public $ExecutionDescription;

    /**
     * @var string
     * When this  represents a Build Customization, this field represents the command line template that is going to be used by a Build Customization task to invoke the tool.
     */
    public $CommandLine;

    /**
     * @var string
     * When this  represents a Build Customization, this field defines the semicolon separated list of additional inputs that are going to be evaluated for the Build Customization target.
     */
    public $AdditionalInputs;

    /**
     * @var string
     * When this  represents a Build Customization, this field defines the semicolon separated list of outputs that are going to be evaluated for the Build Customization target.
     */
    public $Outputs;

    /**
     * @var \Microsoft\Build\Framework\XamlTypes\RuleOverrideMode
     * Gets or sets the method to use when multiple rules with the same name appear in the project to reconcile the rules into one instance.
     */
    public $OverrideMode;

    /**
     * @var bool
     * Gets or sets a value indicating if property pages for this rule should be hidden or not.
     */
    public $PropertyPagesHidden;

    /**
     * Returns all properties partitioned into categories. The return value is never null. The returned list may contain auto-generated categories. Note that if a (or its derived classes) refer to a property that is not specified, then an new Category is generated for the same. If not category is specified for the property, then the property is placed in the "General" category. The list of categories is exactly as specified in the Xaml file. The auto-generated categories come (in no strict order) after the specified categories.
     * @return \System\Collections\Specialized\OrderedDictionary A dictionary whose keys are the  names and the value is the list of properties in that category.
     */
    public function GetPropertiesByCategory() {}

    /**
     * Returns a property with a given name.
     * @param string $propertyName
     * @return \Microsoft\Build\Framework\XamlTypes\BaseProperty The property, or null if one with a matching name could not be found.
     */
    public function GetProperty($propertyName) {}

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
