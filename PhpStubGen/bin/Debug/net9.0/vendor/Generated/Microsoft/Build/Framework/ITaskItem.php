<?php
declare(strict_types=1);

namespace Microsoft\Build\Framework;

/**
 * Stub generated from .NET type Microsoft.Build.Framework.ITaskItem
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * This interface defines a project item that can be consumed and emitted by tasks.
 */
interface ITaskItem
{
    /**
     * @property string $ItemSpec Gets or sets the item "specification" e.g. for disk-based items this would be the file path.
     * @property \System\Collections\ICollection $MetadataNames Gets the names of all the metadata on the item. Includes the built-in metadata like "FullPath".
     * @property int $MetadataCount Gets the number of pieces of metadata on the item. Includes both custom and built-in metadata.
     */
    /**
     * Allows the values of metadata on the item to be queried.
     * @param string $metadataName The name of the metadata to retrieve.
     * @return string The value of the specified metadata.
     */
    public function GetMetadata($metadataName);

    /**
     * Allows a piece of custom metadata to be set on the item.
     * @param string $metadataName The name of the metadata to set.
     * @param string $metadataValue The metadata value.
     * @return void
     */
    public function SetMetadata($metadataName, $metadataValue);

    /**
     * Allows the removal of custom metadata set on the item.
     * @param string $metadataName The name of the metadata to remove.
     * @return void
     */
    public function RemoveMetadata($metadataName);

    /**
     * Allows custom metadata on the item to be copied to another item.
     * @param \Microsoft\Build\Framework\ITaskItem $destinationItem The item to copy metadata to.
     * @return void
     */
    public function CopyMetadataTo($destinationItem);

    /**
     * Get the collection of custom metadata. This does not include built-in metadata.
     * @return \System\Collections\IDictionary Dictionary of cloned metadata
     */
    public function CloneCustomMetadata();

}
