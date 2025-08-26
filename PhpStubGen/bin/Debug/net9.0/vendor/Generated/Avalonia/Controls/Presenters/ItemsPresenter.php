<?php
declare(strict_types=1);

namespace Avalonia\Controls\Presenters;

/**
 * Stub generated from .NET type Avalonia.Controls.Presenters.ItemsPresenter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Presents items inside an .
 */
class ItemsPresenter extends \Avalonia\Controls\Control implements \Avalonia\Controls\Primitives\ILogicalScrollable
{
    /**
     * @var \Avalonia\Controls\Panel
     * Gets the panel used to display the items.
     */
    public $Panel;

    /**
     * @return void
     */
    public function ApplyTemplate() {}

    /**
     * @return bool
     */
    public function get_CanHorizontallyScroll() {}

    /**
     * @param bool $value
     * @return void
     */
    public function set_CanHorizontallyScroll($value) {}

    /**
     * @return bool
     */
    public function get_CanVerticallyScroll() {}

    /**
     * @param bool $value
     * @return void
     */
    public function set_CanVerticallyScroll($value) {}

    /**
     * @return bool
     */
    public function get_IsLogicalScrollEnabled() {}

    /**
     * @return \Avalonia\Size
     */
    public function get_ScrollSize() {}

    /**
     * @return \Avalonia\Size
     */
    public function get_PageScrollSize() {}

    /**
     * @param \System\EventHandler $value
     * @return void
     */
    public function add_ScrollInvalidated($value) {}

    /**
     * @param \System\EventHandler $value
     * @return void
     */
    public function remove_ScrollInvalidated($value) {}

    /**
     * Attempts to bring a portion of the target visual into view by scrolling the content.
     * @param \Avalonia\Controls\Control $target The target visual.
     * @param \Avalonia\Rect $targetRect The portion of the target visual to bring into view.
     * @return bool True if the scroll offset was changed; otherwise false.
     */
    public function BringIntoView($target, $targetRect) {}

    /**
     * Gets the next control in the specified direction.
     * @param \Avalonia\Input\NavigationDirection $direction The movement direction.
     * @param \Avalonia\Controls\Control $from The control from which movement begins.
     * @return \Avalonia\Controls\Control The control.
     */
    public function GetControlInDirection($direction, $from) {}

    /**
     * Raises the  event.
     * @param \System\EventArgs $e The event args.
     * @return void
     */
    public function RaiseScrollInvalidated($e) {}

}
