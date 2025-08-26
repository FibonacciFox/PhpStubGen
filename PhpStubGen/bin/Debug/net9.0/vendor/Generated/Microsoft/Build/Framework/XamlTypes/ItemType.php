<?php
declare(strict_types=1);

namespace Microsoft\Build\Framework\XamlTypes;

/**
 * Stub generated from .NET type Microsoft.Build.Framework.XamlTypes.ItemType
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Used to deserialize the item type information
 */
class ItemType implements \System\ComponentModel\ISupportInitialize, \Microsoft\Build\Framework\XamlTypes\IProjectSchemaNode
{
    /**
     * @var string
     * serializes IItemType.Name
     */
    public $Name;

    /**
     * @var string
     * serializes IItemType.DisplayName
     */
    public $DisplayName;

    /**
     * @var string
     * serializes IItemType.ItemType
     */
    public $DefaultContentType;

    /**
     * @var bool
     * serializes IItemType.UpToDateCheckInput
     */
    public $UpToDateCheckInput;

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
