<?php
declare(strict_types=1);

namespace Avalonia\Automation\Peers;

/**
 * Stub generated from .NET type Avalonia.Automation.Peers.AutomationPeer
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides a base class that exposes an element to UI Automation.
 */
abstract class AutomationPeer
{
    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when the children of the automation peer have changed.
     * Use: $hook = $this->ChildrenChanged->add(callable $callback);
     */
    public $ChildrenChanged;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when a property value of the automation peer has changed.
     * Use: $hook = $this->PropertyChanged->add(callable $callback);
     */
    public $PropertyChanged;

    /**
     * Attempts to bring the element associated with the automation peer into view.
     * @return void
     */
    public function BringIntoView() {}

    /**
     * Gets the accelerator key combinations for the element that is associated with the UI Automation peer.
     * @return string
     */
    public function GetAcceleratorKey() {}

    /**
     * Gets the access key for the element that is associated with the automation peer.
     * @return string
     */
    public function GetAccessKey() {}

    /**
     * Gets the control type for the element that is associated with the UI Automation peer.
     * @return \Avalonia\Automation\Peers\AutomationControlType
     */
    public function GetAutomationControlType() {}

    /**
     * Gets the automation ID of the element that is associated with the UI Automation peer.
     * @return string
     */
    public function GetAutomationId() {}

    /**
     * Gets the bounding rectangle of the element that is associated with the automation peer in top-level coordinates.
     * @return \Avalonia\Rect
     */
    public function GetBoundingRectangle() {}

    /**
     * Gets a string that describes the class of the element.
     * @return string
     */
    public function GetClassName() {}

    /**
     * Gets the automation peer for the label that is targeted to the element.
     * @return \Avalonia\Automation\Peers\AutomationPeer
     */
    public function GetLabeledBy() {}

    /**
     * Gets a human-readable localized string that represents the type of the control that is associated with this automation peer.
     * @return string
     */
    public function GetLocalizedControlType() {}

    /**
     * Gets text that describes the element that is associated with this automation peer.
     * @return string
     */
    public function GetName() {}

    /**
     * Gets text that provides help for the element that is associated with this automation peer.
     * @return string
     */
    public function GetHelpText() {}

    /**
     * Gets the  that is the parent of this .
     * @return \Avalonia\Automation\Peers\AutomationPeer
     */
    public function GetParent() {}

    /**
     * Gets the  that is the root of this 's visual tree.
     * @return \Avalonia\Automation\Peers\AutomationPeer
     */
    public function GetVisualRoot() {}

    /**
     * Gets a value that indicates whether the element that is associated with this automation peer currently has keyboard focus.
     * @return bool
     */
    public function HasKeyboardFocus() {}

    /**
     * Gets a value that indicates whether the element that is associated with this automation peer contains data that is presented to the user.
     * @return bool
     */
    public function IsContentElement() {}

    /**
     * Gets a value that indicates whether the element is understood by the user as interactive or as contributing to the logical structure of the control in the GUI.
     * @return bool
     */
    public function IsControlElement() {}

    /**
     * Gets a value indicating whether the control is enabled for user interaction.
     * @return bool
     */
    public function IsEnabled() {}

    /**
     * Gets a value that indicates whether the element can accept keyboard focus.
     * @return bool
     */
    public function IsKeyboardFocusable() {}

    /**
     * Gets a value that indicates whether an element is off the screen.
     * @return bool
     */
    public function IsOffscreen() {}

    /**
     * Sets the keyboard focus on the element that is associated with this automation peer.
     * @return void
     */
    public function SetFocus() {}

    /**
     * Shows the context menu for the element that is associated with this automation peer.
     * @return bool true if a context menu is present for the element; otherwise false.
     */
    public function ShowContextMenu() {}

    /**
     * Raises an event to notify the automation client of a changed property value.
     * @param \Avalonia\Automation\AutomationProperty $property The property that changed.
     * @param \System\Object $oldValue The previous value of the property.
     * @param \System\Object $newValue The new value of the property.
     * @return void
     */
    public function RaisePropertyChangedEvent($property, $oldValue, $newValue) {}

}
