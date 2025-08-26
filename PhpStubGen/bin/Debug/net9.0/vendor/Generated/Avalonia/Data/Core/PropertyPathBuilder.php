<?php
declare(strict_types=1);

namespace Avalonia\Data\Core;

/**
 * Stub generated from .NET type Avalonia.Data.Core.PropertyPathBuilder
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class PropertyPathBuilder
{
    /**
     * @param \Avalonia\Data\Core\IPropertyInfo $property
     * @return \Avalonia\Data\Core\PropertyPathBuilder
     */
    public function Property($property) {}

    /**
     * @return \Avalonia\Data\Core\PropertyPathBuilder
     */
    public function ChildTraversal() {}

    /**
     * @param \System\Type $type
     * @return \Avalonia\Data\Core\PropertyPathBuilder
     */
    public function EnsureType($type) {}

    /**
     * @param \System\Type $type
     * @return \Avalonia\Data\Core\PropertyPathBuilder
     */
    public function Cast($type) {}

    /**
     * @return \Avalonia\Data\Core\PropertyPath
     */
    public function Build() {}

}
