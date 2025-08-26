<?php
declare(strict_types=1);

namespace Avalonia\Input;

/**
 * Stub generated from .NET type Avalonia.Input.InputElement
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Implements input-related functionality for a control.
 */
class InputElement extends \Avalonia\Interactivity\Interactive implements \Avalonia\Input\IInputElement
{
    /**
     * @var bool
     * Gets or sets a value indicating whether the control can receive focus.
     */
    public $Focusable;

    /**
     * @var bool
     * Gets or sets a value indicating whether the control is enabled for user interaction.
     */
    public $IsEnabled;

    /**
     * @var \Avalonia\Input\Cursor
     * Gets or sets associated mouse cursor.
     */
    public $Cursor;

    /**
     * @var bool
     * Gets a value indicating whether keyboard focus is anywhere within the element or its visual tree child elements.
     */
    public $IsKeyboardFocusWithin;

    /**
     * @var bool
     * Gets a value indicating whether the control is focused.
     */
    public $IsFocused;

    /**
     * @var bool
     * Gets or sets a value indicating whether the control is considered for hit testing.
     */
    public $IsHitTestVisible;

    /**
     * @var bool
     * Gets a value indicating whether the pointer is currently over the control.
     */
    public $IsPointerOver;

    /**
     * @var bool
     * Gets or sets a value that indicates whether the control is included in tab navigation.
     */
    public $IsTabStop;

    /**
     * @var bool
     */
    public $IsEffectivelyEnabled;

    /**
     * @var int
     * Gets or sets a value that determines the order in which elements receive focus when the user navigates through controls by pressing the Tab key.
     */
    public $TabIndex;

    /**
     * @var \Avalonia\Input\GestureRecognizers\GestureRecognizerCollection
     */
    public $GestureRecognizers;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when the control receives focus.
     * Use: $hook = $this->GotFocus->add(callable $callback);
     */
    public $GotFocus;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when the control loses focus.
     * Use: $hook = $this->LostFocus->add(callable $callback);
     */
    public $LostFocus;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when a key is pressed while the control has focus.
     * Use: $hook = $this->KeyDown->add(callable $callback);
     */
    public $KeyDown;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when a key is released while the control has focus.
     * Use: $hook = $this->KeyUp->add(callable $callback);
     */
    public $KeyUp;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when a user typed some text while the control has focus.
     * Use: $hook = $this->TextInput->add(callable $callback);
     */
    public $TextInput;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when an input element gains input focus and input method is looking for the corresponding client
     * Use: $hook = $this->TextInputMethodClientRequested->add(callable $callback);
     */
    public $TextInputMethodClientRequested;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when the pointer enters the control.
     * Use: $hook = $this->PointerEntered->add(callable $callback);
     */
    public $PointerEntered;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when the pointer leaves the control.
     * Use: $hook = $this->PointerExited->add(callable $callback);
     */
    public $PointerExited;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when the pointer moves over the control.
     * Use: $hook = $this->PointerMoved->add(callable $callback);
     */
    public $PointerMoved;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when the pointer is pressed over the control.
     * Use: $hook = $this->PointerPressed->add(callable $callback);
     */
    public $PointerPressed;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when the pointer is released over the control.
     * Use: $hook = $this->PointerReleased->add(callable $callback);
     */
    public $PointerReleased;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when the control or its child control loses the pointer capture for any reason, event will not be triggered for a parent control if capture was transferred to another child of that parent control
     * Use: $hook = $this->PointerCaptureLost->add(callable $callback);
     */
    public $PointerCaptureLost;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when the mouse is scrolled over the control.
     * Use: $hook = $this->PointerWheelChanged->add(callable $callback);
     */
    public $PointerWheelChanged;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when a tap gesture occurs on the control.
     * Use: $hook = $this->Tapped->add(callable $callback);
     */
    public $Tapped;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when a hold gesture occurs on the control.
     * Use: $hook = $this->Holding->add(callable $callback);
     */
    public $Holding;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when a double-tap gesture occurs on the control.
     * Use: $hook = $this->DoubleTapped->add(callable $callback);
     */
    public $DoubleTapped;

    /**
     * @param \Avalonia\Input\NavigationMethod $method
     * @param \Avalonia\Input\KeyModifiers $keyModifiers
     * @return bool
     */
    public function Focus($method = null, $keyModifiers = null) {}

    /**
     * @return bool
     */
    public function get_Focusable() {}

    /**
     * @return bool
     */
    public function get_IsEnabled() {}

    /**
     * @return \Avalonia\Input\Cursor
     */
    public function get_Cursor() {}

    /**
     * @return bool
     */
    public function get_IsEffectivelyEnabled() {}

    /**
     * @return bool
     */
    public function get_IsEffectivelyVisible() {}

    /**
     * @return bool
     */
    public function get_IsKeyboardFocusWithin() {}

    /**
     * @return bool
     */
    public function get_IsFocused() {}

    /**
     * @return bool
     */
    public function get_IsHitTestVisible() {}

    /**
     * @return bool
     */
    public function get_IsPointerOver() {}

    /**
     * Adds a handler for the specified routed event.
     * @param \Avalonia\Interactivity\RoutedEvent $routedEvent The routed event.
     * @param \System\Delegate $handler The handler.
     * @param \Avalonia\Interactivity\RoutingStrategies $routes The routing strategies to listen to.
     * @param bool $handledEventsToo Whether handled events should also be listened for.
     * @return void A disposable that terminates the event subscription.
     */
    public function AddHandler($routedEvent, $handler, $routes = null, $handledEventsToo = null) {}

    /**
     * Removes a handler for the specified routed event.
     * @param \Avalonia\Interactivity\RoutedEvent $routedEvent The routed event.
     * @param \System\Delegate $handler The handler.
     * @return void
     */
    public function RemoveHandler($routedEvent, $handler) {}

    /**
     * Raises a routed event.
     * @param \Avalonia\Interactivity\RoutedEventArgs $e The event args.
     * @return void
     */
    public function RaiseEvent($e) {}

}
