<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.ComboBox
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A drop-down list control.
 */
class ComboBox extends \Avalonia\Controls\Primitives\SelectingItemsControl
{
    /**
     * @var bool
     * Gets or sets a value indicating whether the dropdown is currently open.
     */
    public $IsDropDownOpen;

    /**
     * @var float
     * Gets or sets the maximum height for the dropdown list.
     */
    public $MaxDropDownHeight;

    /**
     * @var \System\Object
     * Gets or sets the item to display as the control's content.
     */
    public $SelectionBoxItem;

    /**
     * @var string
     * Gets or sets the PlaceHolder text.
     */
    public $PlaceholderText;

    /**
     * @var \Avalonia\Media\IBrush
     * Gets or sets the Brush that renders the placeholder text.
     */
    public $PlaceholderForeground;

    /**
     * @var \Avalonia\Layout\HorizontalAlignment
     * Gets or sets the horizontal alignment of the content within the control.
     */
    public $HorizontalContentAlignment;

    /**
     * @var \Avalonia\Layout\VerticalAlignment
     * Gets or sets the vertical alignment of the content within the control.
     */
    public $VerticalContentAlignment;

    /**
     * @var \Avalonia\Controls\Templates\IDataTemplate
     * Gets or sets the DataTemplate used to display the selected item. This has a higher priority than  if set.
     */
    public $SelectionBoxItemTemplate;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs after the drop-down (popup) list of the  closes.
     * Use: $hook = $this->DropDownClosed->add(callable $callback);
     */
    public $DropDownClosed;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs after the drop-down (popup) list of the  opens.
     * Use: $hook = $this->DropDownOpened->add(callable $callback);
     */
    public $DropDownOpened;

    /**
     * Clears the selection
     * @return void
     */
    public function Clear() {}

}
