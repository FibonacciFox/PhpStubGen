<?php
declare(strict_types=1);

namespace Avalonia\Controls\Primitives;

/**
 * Stub generated from .NET type Avalonia.Controls.Primitives.ILogicalScrollable
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Interface implemented by controls that handle their own scrolling when placed inside a .
 */
interface ILogicalScrollable extends \Avalonia\Controls\Primitives\IScrollable
{
    /**
     * @property bool $CanHorizontallyScroll Gets or sets a value indicating whether the content can be scrolled horizontally.
     * @property bool $CanVerticallyScroll Gets or sets a value indicating whether the content can be scrolled horizontally.
     * @property bool $IsLogicalScrollEnabled Gets a value indicating whether logical scrolling is enabled on the control.
     * @property \Avalonia\Size $ScrollSize Gets the size to scroll by, in logical units.
     * @property \Avalonia\Size $PageScrollSize Gets the size to page by, in logical units.
     * @property \Pchp\Core\ClrEvent $ScrollInvalidated Raised when the scroll is invalidated.
     */
    /**
     * Attempts to bring a portion of the target visual into view by scrolling the content.
     * @param \Avalonia\Controls\Control $target The target visual.
     * @param \Avalonia\Rect $targetRect The portion of the target visual to bring into view.
     * @return bool True if the scroll offset was changed; otherwise false.
     */
    public function BringIntoView($target, $targetRect);

    /**
     * Gets the next control in the specified direction.
     * @param \Avalonia\Input\NavigationDirection $direction The movement direction.
     * @param \Avalonia\Controls\Control $from The control from which movement begins.
     * @return \Avalonia\Controls\Control The control.
     */
    public function GetControlInDirection($direction, $from);

    /**
     * Raises the  event.
     * @param \System\EventArgs $e The event args.
     * @return void
     */
    public function RaiseScrollInvalidated($e);

}
