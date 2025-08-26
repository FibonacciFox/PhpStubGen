<?php
declare(strict_types=1);

namespace Avalonia\Controls\Templates;

/**
 * Stub generated from .NET type Avalonia.Controls.Templates.ITreeDataTemplate
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Interface representing a template used to build hierarchical data.
 */
interface ITreeDataTemplate extends \Avalonia\Controls\Templates\IDataTemplate
{
    /**
     * Selects the child items of an item.
     * @param \System\Object $item The item.
     * @return \Avalonia\Data\InstancedBinding An  holding the items, or an observable that tracks the items. May return null if no child items.
     */
    public function ItemsSelector($item);

}
