<?php
declare(strict_types=1);

namespace Microsoft\Build\Framework\XamlTypes;

/**
 * Stub generated from .NET type Microsoft.Build.Framework.XamlTypes.ContentType
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Used to deserialize the content type information
 */
class ContentType implements \System\ComponentModel\ISupportInitialize, \Microsoft\Build\Framework\XamlTypes\IProjectSchemaNode
{
    /**
     * @var string
     * serializes IContentType.Name
     */
    public $Name;

    /**
     * @var string
     * serializes IContentType.DisplayName
     */
    public $DisplayName;

    /**
     * @var string
     * serializes IContentType.ItemType
     */
    public $ItemType;

    /**
     * @var bool
     * serializes IContentType.DefaultContentTypeForItemType
     */
    public $DefaultContentTypeForItemType;

    /**
     * @var string
     * This property was never used for anything.  It should have been removed before we shipped MSBuild 4.0.
     */
    public $ItemGroupName;

    /**
     * Access metadata in convenient way
     * @param string $metadataName
     * @return string
     */
    public function GetMetadata($metadataName) {}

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
