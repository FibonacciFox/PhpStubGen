<?php
declare(strict_types=1);

namespace Avalonia\Controls\Primitives;

/**
 * Stub generated from .NET type Avalonia.Controls.Primitives.SelectingItemsControl
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * An  that maintains a selection.
 */
class SelectingItemsControl extends \Avalonia\Controls\ItemsControl
{
    /**
     * @var bool
     * Gets or sets a value indicating whether to automatically scroll to newly selected items.
     */
    public $AutoScrollToSelectedItem;

    /**
     * @var int
     * Gets or sets the index of the selected item.
     */
    public $SelectedIndex;

    /**
     * @var \System\Object
     * Gets or sets the selected item.
     */
    public $SelectedItem;

    /**
     * @var \Avalonia\Data\IBinding
     * Gets the  instance used to obtain the property
     */
    public $SelectedValueBinding;

    /**
     * @var \System\Object
     * Gets or sets the value of the selected item, obtained using
     */
    public $SelectedValue;

    /**
     * @var bool
     * Gets or sets a value that specifies whether a user can jump to a value by typing.
     */
    public $IsTextSearchEnabled;

    /**
     * @var bool
     * Gets or sets a value which indicates whether to wrap around when the first or last item is reached.
     */
    public $WrapSelection;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when the control's selection changes.
     * Use: $hook = $this->SelectionChanged->add(callable $callback);
     */
    public $SelectionChanged;

    /**
     * @return void
     */
    public function BeginInit() {}

    /**
     * @return void
     */
    public function EndInit() {}

    /**
     * Gets the value of the  on the specified control.
     * @param \Avalonia\Controls\Control $control The control.
     * @return bool The value of the attached property.
     */
    public static function GetIsSelected($control) {}

    /**
     * Gets the value of the  on the specified control.
     * @param \Avalonia\Controls\Control $control The control.
     * @param bool $value The value of the property.
     * @return void The value of the attached property.
     */
    public static function SetIsSelected($control, $value) {}

}
