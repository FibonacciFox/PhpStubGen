<?php
declare(strict_types=1);

namespace Avalonia\Input;

/**
 * Stub generated from .NET type Avalonia.Input.IInputElement
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines input-related functionality for a control.
 */
interface IInputElement
{
    /**
     * @property bool $Focusable Gets or sets a value indicating whether the control can receive keyboard focus.
     * @property bool $IsEnabled Gets or sets a value indicating whether the control is enabled for user interaction.
     * @property \Avalonia\Input\Cursor $Cursor Gets or sets the associated mouse cursor.
     * @property bool $IsEffectivelyEnabled Gets a value indicating whether this control and all its parents are enabled.
     * @property bool $IsEffectivelyVisible Gets a value indicating whether this control and all its parents are visible.
     * @property bool $IsKeyboardFocusWithin Gets a value indicating whether keyboard focus is anywhere within the element or its visual tree child elements.
     * @property bool $IsFocused Gets a value indicating whether the control is focused.
     * @property bool $IsHitTestVisible Gets a value indicating whether the control is considered for hit testing.
     * @property bool $IsPointerOver Gets a value indicating whether the pointer is currently over the control.
     * @property \Pchp\Core\ClrEvent $GotFocus Occurs when the control receives focus.
     * @property \Pchp\Core\ClrEvent $LostFocus Occurs when the control loses focus.
     * @property \Pchp\Core\ClrEvent $KeyDown Occurs when a key is pressed while the control has focus.
     * @property \Pchp\Core\ClrEvent $KeyUp Occurs when a key is released while the control has focus.
     * @property \Pchp\Core\ClrEvent $TextInput Occurs when a user typed some text while the control has focus.
     * @property \Pchp\Core\ClrEvent $PointerEntered Occurs when the pointer enters the control.
     * @property \Pchp\Core\ClrEvent $PointerExited Occurs when the pointer leaves the control.
     * @property \Pchp\Core\ClrEvent $PointerPressed Occurs when the pointer is pressed over the control.
     * @property \Pchp\Core\ClrEvent $PointerMoved Occurs when the pointer moves over the control.
     * @property \Pchp\Core\ClrEvent $PointerReleased Occurs when the pointer is released over the control.
     * @property \Pchp\Core\ClrEvent $PointerWheelChanged Occurs when the mouse wheel is scrolled over the control.
     */
    /**
     * Focuses the control.
     * @param \Avalonia\Input\NavigationMethod $method The method by which focus was changed.
     * @param \Avalonia\Input\KeyModifiers $keyModifiers Any key modifiers active at the time of focus.
     * @return bool
     */
    public function Focus($method = null, $keyModifiers = null);

    /**
     * Adds a handler for the specified routed event.
     * @param \Avalonia\Interactivity\RoutedEvent $routedEvent The routed event.
     * @param \System\Delegate $handler The handler.
     * @param \Avalonia\Interactivity\RoutingStrategies $routes The routing strategies to listen to.
     * @param bool $handledEventsToo Whether handled events should also be listened for.
     * @return void A disposable that terminates the event subscription.
     */
    public function AddHandler($routedEvent, $handler, $routes = null, $handledEventsToo = null);

    /**
     * Removes a handler for the specified routed event.
     * @param \Avalonia\Interactivity\RoutedEvent $routedEvent The routed event.
     * @param \System\Delegate $handler The handler.
     * @return void
     */
    public function RemoveHandler($routedEvent, $handler);

    /**
     * Raises a routed event.
     * @param \Avalonia\Interactivity\RoutedEventArgs $e The event args.
     * @return void
     */
    public function RaiseEvent($e);

}
