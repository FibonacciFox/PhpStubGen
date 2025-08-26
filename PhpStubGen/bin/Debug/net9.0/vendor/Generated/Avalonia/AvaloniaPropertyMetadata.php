<?php
declare(strict_types=1);

namespace Avalonia;

/**
 * Stub generated from .NET type Avalonia.AvaloniaPropertyMetadata
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Base class for avalonia property metadata.
 */
abstract class AvaloniaPropertyMetadata
{
    /**
     * @var \Avalonia\Data\BindingMode
     * Gets the default binding mode for the property.
     */
    public $DefaultBindingMode;

    /**
     * @var bool
     * Gets whether this instance is read-only and can't be modified.
     */
    public $IsReadOnly;

    /**
     * Merges the metadata with the base metadata.
     * @param \Avalonia\AvaloniaPropertyMetadata $baseMetadata The base metadata to merge.
     * @param \Avalonia\AvaloniaProperty $property The property to which the metadata is being applied.
     * @return void
     */
    public function Merge($baseMetadata, $property) {}

    /**
     * Makes this instance read-only. No further modifications are allowed after this call.
     * @return void
     */
    public function Freeze() {}

    /**
     * Gets a copy of this object configured for use with any owner type.
     * @return \Avalonia\AvaloniaPropertyMetadata
     */
    public function GenerateTypeSafeMetadata() {}

}
