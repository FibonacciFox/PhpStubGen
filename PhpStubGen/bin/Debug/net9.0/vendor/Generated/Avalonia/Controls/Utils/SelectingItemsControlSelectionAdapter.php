<?php
declare(strict_types=1);

namespace Avalonia\Controls\Utils;

/**
 * Stub generated from .NET type Avalonia.Controls.Utils.SelectingItemsControlSelectionAdapter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the selection adapter contained in the drop-down portion of an  control.
 */
class SelectingItemsControlSelectionAdapter implements \Avalonia\Controls\Utils\ISelectionAdapter
{
    /**
     * @var \Avalonia\Controls\Primitives\SelectingItemsControl
     * Gets or sets the underlying  control.
     */
    public $SelectorControl;

    /**
     * @var \System\Object
     * Gets or sets the selected item of the selection adapter.
     */
    public $SelectedItem;

    /**
     * @var \System\Collections\IEnumerable
     * Gets or sets a collection that is used to generate the content of the selection adapter.
     */
    public $ItemsSource;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when the  property value changes.
     * Use: $hook = $this->SelectionChanged->add(callable $callback);
     */
    public $SelectionChanged;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when an item is selected and is committed to the underlying  control.
     * Use: $hook = $this->Commit->add(callable $callback);
     */
    public $Commit;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when a selection is canceled before it is committed.
     * Use: $hook = $this->Cancel->add(callable $callback);
     */
    public $Cancel;

    /**
     * Provides handling for the event that occurs when a key is pressed while the drop-down portion of the has focus.
     * @param \Avalonia\Input\KeyEventArgs $e A that contains data about the event.
     * @return void
     */
    public function HandleKeyDown($e) {}

    /**
     * @return \System\Object
     */
    public function get_SelectedItem() {}

    /**
     * @param \System\Object $value
     * @return void
     */
    public function set_SelectedItem($value) {}

    /**
     * @return \System\Collections\IEnumerable
     */
    public function get_ItemsSource() {}

    /**
     * @param \System\Collections\IEnumerable $value
     * @return void
     */
    public function set_ItemsSource($value) {}

}
