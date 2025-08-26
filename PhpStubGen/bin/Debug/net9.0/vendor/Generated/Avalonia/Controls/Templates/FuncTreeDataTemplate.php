<?php
declare(strict_types=1);

namespace Avalonia\Controls\Templates;

/**
 * Stub generated from .NET type Avalonia.Controls.Templates.FuncTreeDataTemplate
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A template used to build hierarchical data.
 */
class FuncTreeDataTemplate extends \Avalonia\Controls\Templates\FuncDataTemplate implements \Avalonia\Controls\Templates\ITreeDataTemplate
{
    /**
     * Selects the child items of an item.
     * @param \System\Object $item The item.
     * @return \Avalonia\Data\InstancedBinding The child items, or null if no child items.
     */
    public function ItemsSelector($item) {}

    /**
     * @param \System\Object $param
     * @return \Avalonia\Controls\Control
     */
    public function Build($param) {}

    /**
     * @return \System\Type
     */
    public function GetType() {}

    /**
     * @return string
     */
    public function ToString() {}

    /**
     * @param \System\Object $obj
     * @return bool
     */
    public function Equals($obj) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

}
