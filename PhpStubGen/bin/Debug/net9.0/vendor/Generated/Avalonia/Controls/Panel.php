<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.Panel
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Base class for controls that can contain multiple children.
 */
class Panel extends \Avalonia\Controls\Control implements \Avalonia\LogicalTree\IChildIndexProvider
{
    /**
     * @var \Avalonia\Controls\Controls
     * Gets the children of the .
     */
    public $Children;

    /**
     * @var \Avalonia\Media\IBrush
     * Gets or Sets Panel background brush.
     */
    public $Background;

    /**
     * @var bool
     * Gets whether the  hosts the items created by an .
     */
    public $IsItemsHost;

    /**
     * Renders the visual to a .
     * @param \Avalonia\Media\DrawingContext $context The drawing context.
     * @return void
     */
    public function Render($context) {}

    /**
     * Gets child's actual index in order of the original source.
     * @param \Avalonia\LogicalTree\ILogical $child Logical child.
     * @return int Index or -1 if child was not found.
     */
    public function GetChildIndex($child) {}

}
