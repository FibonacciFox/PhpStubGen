<?php
declare(strict_types=1);

namespace Microsoft\Build\Utilities;

/**
 * Stub generated from .NET type Microsoft.Build.Utilities.TaskItem
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * This class represents a single item of the project, as it is passed into a task. TaskItems do not exactly correspond to item elements in project files, because then tasks would have access to data that wasn't explicitly passed into the task via the project file. It's not a security issue, but more just an issue with project file clarity and transparency.  Note: This class has to be sealed.  It has to be sealed because the engine instantiates it's own copy of this type and thus if someone were to extend it, they would not get the desired behavior from the engine.
 */
class TaskItem extends \System\MarshalByRefObject implements \Microsoft\Build\Framework\ITaskItem2, \Microsoft\Build\Framework\IMetadataContainer
{
    /**
     * @var string
     * Gets or sets the item-spec.
     */
    public $ItemSpec;

    /**
     * @var \System\Collections\ICollection
     * Gets the names of all the item's metadata.
     */
    public $MetadataNames;

    /**
     * @var int
     * Gets the number of metadata set on the item.
     */
    public $MetadataCount;

    /**
     * Removes one of the arbitrary metadata on the item.
     * @param string $metadataName Name of metadata to remove.
     * @return void
     */
    public function RemoveMetadata($metadataName) {}

    /**
     * Sets one of the arbitrary metadata on the item.
     * @param string $metadataName Name of metadata to set or change.
     * @param string $metadataValue Value of metadata.
     * @return void
     */
    public function SetMetadata($metadataName, $metadataValue) {}

    /**
     * Retrieves one of the arbitrary metadata on the item. If not found, returns empty string.
     * @param string $metadataName The name of the metadata to retrieve.
     * @return string The metadata value.
     */
    public function GetMetadata($metadataName) {}

    /**
     * Copy the metadata (but not the ItemSpec) to destinationItem. If a particular metadata already exists on the destination item, then it is not overwritten -- the original value wins.
     * @param \Microsoft\Build\Framework\ITaskItem $destinationItem The item to copy metadata to.
     * @return void
     */
    public function CopyMetadataTo($destinationItem) {}

    /**
     * Get the collection of custom metadata. This does not include built-in metadata.
     * @return \System\Collections\IDictionary
     */
    public function CloneCustomMetadata() {}

    /**
     * Gets the item-spec.
     * @return string The item-spec string.
     */
    public function ToString() {}

    /**
     * Overridden to give this class infinite lease time. Otherwise we end up with a limited lease (5 minutes I think) and instances can expire if they take long time processing.
     * @return \System\Object
     */
    public function InitializeLifetimeService() {}

    /**
     * @return string
     */
    public function get_EvaluatedIncludeEscaped() {}

    /**
     * @param string $value
     * @return void
     */
    public function set_EvaluatedIncludeEscaped($value) {}

    /**
     * Allows the values of metadata on the item to be queried.
     * @param string $metadataName
     * @return string
     */
    public function GetMetadataValueEscaped($metadataName) {}

    /**
     * Allows a piece of custom metadata to be set on the item.  Assumes that the value passed in is unescaped, and escapes the value as necessary in order to maintain its value.
     * @param string $metadataName
     * @param string $metadataValue
     * @return void
     */
    public function SetMetadataValueLiteral($metadataName, $metadataValue) {}

    /**
     * ITaskItem2 implementation which returns a clone of the metadata on this object. Values returned are in their original escaped form.
     * @return \System\Collections\IDictionary The cloned metadata, with values' escaping preserved.
     */
    public function CloneCustomMetadataEscaped() {}

}
