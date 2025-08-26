<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.Control
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Base class for Avalonia controls.
 */
class Control extends \Avalonia\Input\InputElement implements \Avalonia\Controls\Templates\IDataTemplateHost, \Avalonia\Rendering\IVisualBrushInitialize, \Avalonia\Styling\ISetterValue
{
    /**
     * @var \Avalonia\Controls\Templates\DataTemplates
     * Gets or sets the data templates for the control.
     */
    public $DataTemplates;

    /**
     * @var \Avalonia\Controls\ContextMenu
     * Gets or sets a context menu to the control.
     */
    public $ContextMenu;

    /**
     * @var \Avalonia\Controls\Primitives\FlyoutBase
     * Gets or sets a context flyout to the control
     */
    public $ContextFlyout;

    /**
     * @var bool
     * Gets a value indicating whether the control is fully constructed in the visual tree and both layout and render are complete.
     */
    public $IsLoaded;

    /**
     * @var \System\Object
     * Gets or sets a user-defined object attached to the control.
     */
    public $Tag;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when the user has completed a context input gesture, such as a right-click.
     * Use: $hook = $this->ContextRequested->add(callable $callback);
     */
    public $ContextRequested;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when the control has been fully constructed in the visual tree and both layout and render are complete.
     * Use: $hook = $this->Loaded->add(callable $callback);
     */
    public $Loaded;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when the control is removed from the visual tree.
     * Use: $hook = $this->Unloaded->add(callable $callback);
     */
    public $Unloaded;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when the bounds (actual size) of the control have changed.
     * Use: $hook = $this->SizeChanged->add(callable $callback);
     */
    public $SizeChanged;

    /**
     * @return \Avalonia\Controls\Templates\DataTemplates
     */
    public function get_DataTemplates() {}

    /**
     * @return bool
     */
    public function get_IsDataTemplatesInitialized() {}

    /**
     * Ensures that the control is ready to use as the visual in a visual brush.
     * @return void
     */
    public function EnsureInitialized() {}

    /**
     * Notifies that the object has been added as a setter value.
     * @param \Avalonia\Styling\SetterBase $setter
     * @return void
     */
    public function Initialize($setter) {}

}
