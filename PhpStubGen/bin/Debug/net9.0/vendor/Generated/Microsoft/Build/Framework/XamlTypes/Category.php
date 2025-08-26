<?php
declare(strict_types=1);

namespace Microsoft\Build\Framework\XamlTypes;

/**
 * Stub generated from .NET type Microsoft.Build.Framework.XamlTypes.Category
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a category to which a  can belong to.
 */
class Category extends \Microsoft\Build\Framework\XamlTypes\CategorySchema implements \System\ComponentModel\ISupportInitialize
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
     * Description of this .
     */
    public $Description;

    /**
     * @var string
     * Subtype of this . Is either Grid (default) or CommandLine.
     */
    public $Subtype;

    /**
     * @var string
     * Help information for this .
     */
    public $HelpString;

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
