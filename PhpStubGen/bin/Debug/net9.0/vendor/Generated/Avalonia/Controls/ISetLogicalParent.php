<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.ISetLogicalParent
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines an interface through which a 's logical parent can be set.
 */
interface ISetLogicalParent
{
    /**
     * Sets the control's parent.
     * @param \Avalonia\LogicalTree\ILogical $parent The parent.
     * @return void
     */
    public function SetParent($parent);

}
