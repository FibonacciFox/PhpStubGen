<?php
declare(strict_types=1);

namespace Avalonia;

/**
 * Stub generated from .NET type Avalonia.StyledElement
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Extends an  with the following features:  - An inherited . - Implements  to allow styling to work on the styled element. - Implements  to form part of a logical tree. - A collection of class strings for custom styling.
 */
class StyledElement extends \Avalonia\Animation\Animatable implements \Avalonia\IDataContextProvider, \Avalonia\LogicalTree\ILogical, \Avalonia\Styling\IThemeVariantHost, \Avalonia\Controls\IResourceHost2, \Avalonia\Styling\IStyleHost, \Avalonia\Controls\ISetLogicalParent, \Avalonia\Controls\ISetInheritanceParent, \System\ComponentModel\ISupportInitialize, \Avalonia\Styling\IStyleable
{
    /**
     * @var string
     * Gets or sets the name of the styled element.
     */
    public $Name;

    /**
     * @var \Avalonia\Controls\Classes
     * Gets or sets the styled element's classes.
     */
    public $Classes;

    /**
     * @var \System\Object
     * Gets or sets the control's data context.
     */
    public $DataContext;

    /**
     * @var bool
     * Gets a value that indicates whether the element has finished initialization.
     */
    public $IsInitialized;

    /**
     * @var \Avalonia\Styling\Styles
     * Gets the styles for the styled element.
     */
    public $Styles;

    /**
     * @var \System\Type
     * Gets the type by which the element is styled.
     */
    public $StyleKey;

    /**
     * @var \Avalonia\Controls\IResourceDictionary
     * Gets or sets the styled element's resource dictionary.
     */
    public $Resources;

    /**
     * @var \Avalonia\AvaloniaObject
     * Gets the styled element whose lookless template this styled element is part of.
     */
    public $TemplatedParent;

    /**
     * @var \Avalonia\Styling\ControlTheme
     * Gets or sets the theme to be applied to the element.
     */
    public $Theme;

    /**
     * @var \Avalonia\StyledElement
     * Gets the styled element's logical parent.
     */
    public $Parent;

    /**
     * @var \Avalonia\Styling\ThemeVariant
     */
    public $ActualThemeVariant;

    /**
     * @var \Pchp\Core\ClrEvent
     * Raised when the styled element is attached to a rooted logical tree.
     * Use: $hook = $this->AttachedToLogicalTree->add(callable $callback);
     */
    public $AttachedToLogicalTree;

    /**
     * @var \Pchp\Core\ClrEvent
     * Raised when the styled element is detached from a rooted logical tree.
     * Use: $hook = $this->DetachedFromLogicalTree->add(callable $callback);
     */
    public $DetachedFromLogicalTree;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when the  property changes.
     * Use: $hook = $this->DataContextChanged->add(callable $callback);
     */
    public $DataContextChanged;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when the styled element has finished initialization.
     * Use: $hook = $this->Initialized->add(callable $callback);
     */
    public $Initialized;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when a resource in this styled element or a parent styled element has changed.
     * Use: $hook = $this->ResourcesChanged->add(callable $callback);
     */
    public $ResourcesChanged;

    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->ActualThemeVariantChanged->add(callable $callback);
     */
    public $ActualThemeVariantChanged;

    /**
     * @return void
     */
    public function BeginInit() {}

    /**
     * @return void
     */
    public function EndInit() {}

    /**
     * Applies styling to the control if the control is initialized and styling is not already applied.
     * @return bool A value indicating whether styling is now applied to the control.
     */
    public function ApplyStyling() {}

    /**
     * @return \System\Object
     */
    public function get_DataContext() {}

    /**
     * @param \System\Object $value
     * @return void
     */
    public function set_DataContext($value) {}

    /**
     * @return bool
     */
    public function get_IsAttachedToLogicalTree() {}

    /**
     * @return \Avalonia\LogicalTree\ILogical
     */
    public function get_LogicalParent() {}

    /**
     * Notifies the control that it is being attached to a rooted logical tree.
     * @param \Avalonia\LogicalTree\LogicalTreeAttachmentEventArgs $e The event args.
     * @return void
     */
    public function NotifyAttachedToLogicalTree($e) {}

    /**
     * Notifies the control that it is being detached from a rooted logical tree.
     * @param \Avalonia\LogicalTree\LogicalTreeAttachmentEventArgs $e The event args.
     * @return void
     */
    public function NotifyDetachedFromLogicalTree($e) {}

    /**
     * Notifies the control that a change has been made to resources that apply to it.
     * @param \Avalonia\Controls\ResourcesChangedEventArgs $e The event args.
     * @return void
     */
    public function NotifyResourcesChanged($e) {}

    /**
     * @return \Avalonia\Styling\ThemeVariant
     */
    public function get_ActualThemeVariant() {}

    /**
     * @param \System\EventHandler $value
     * @return void
     */
    public function add_ActualThemeVariantChanged($value) {}

    /**
     * @param \System\EventHandler $value
     * @return void
     */
    public function remove_ActualThemeVariantChanged($value) {}

    /**
     * @param \Avalonia\Controls\ResourcesChangedToken $token
     * @return void
     */
    public function NotifyHostedResourcesChanged($token) {}

    /**
     * @return bool
     */
    public function get_IsStylesInitialized() {}

    /**
     * @return \Avalonia\Styling\Styles
     */
    public function get_Styles() {}

    /**
     * @return \Avalonia\Styling\IStyleHost
     */
    public function get_StylingParent() {}

    /**
     * Sets the control's parent.
     * @param \Avalonia\LogicalTree\ILogical $parent The parent.
     * @return void
     */
    public function SetParent($parent) {}

    /**
     * @return \System\Type
     */
    public function get_StyleKey() {}

    /**
     * @return \Avalonia\AvaloniaObject
     */
    public function get_TemplatedParent() {}

}
