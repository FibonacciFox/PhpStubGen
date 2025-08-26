<?php
declare(strict_types=1);

namespace Microsoft\Build\Framework;

/**
 * Stub generated from .NET type Microsoft.Build.Framework.ITaskItem2
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * This interface adds escaping support to the ITaskItem interface.
 */
interface ITaskItem2 extends \Microsoft\Build\Framework\ITaskItem
{
    /**
     * @property string $EvaluatedIncludeEscaped Gets or sets the item include value e.g. for disk-based items this would be the file path.
     */
    /**
     * Allows the values of metadata on the item to be queried.
     * @param string $metadataName
     * @return string
     */
    public function GetMetadataValueEscaped($metadataName);

    /**
     * Allows a piece of custom metadata to be set on the item.  Assumes that the value passed in is unescaped, and escapes the value as necessary in order to maintain its value.
     * @param string $metadataName
     * @param string $metadataValue
     * @return void
     */
    public function SetMetadataValueLiteral($metadataName, $metadataValue);

    /**
     * ITaskItem2 implementation which returns a clone of the metadata on this object. Values returned are in their original escaped form.
     * @return \System\Collections\IDictionary The cloned metadata, with values' escaping preserved.
     */
    public function CloneCustomMetadataEscaped();

}
