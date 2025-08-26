<?php
declare(strict_types=1);

namespace Avalonia\Controls\Primitives;

/**
 * Stub generated from .NET type Avalonia.Controls.Primitives.IPopupHost
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the top-level control opened by a .
 */
interface IPopupHost extends \System\IDisposable, \Avalonia\Input\IFocusScope
{
    /**
     * @property float $Width Gets or sets the fixed width of the popup.
     * @property float $MinWidth Gets or sets the minimum width of the popup.
     * @property float $MaxWidth Gets or sets the maximum width of the popup.
     * @property float $Height Gets or sets the fixed height of the popup.
     * @property float $MinHeight Gets or sets the minimum height of the popup.
     * @property float $MaxHeight Gets or sets the maximum height of the popup.
     * @property \Avalonia\Controls\Presenters\ContentPresenter $Presenter Gets the presenter from the control's template.
     * @property bool $Topmost Gets or sets whether the popup appears on top of all other windows.
     * @property \Avalonia\Media\Transform $Transform Gets or sets a transform that will be applied to the popup.
     * @property \Avalonia\Visual $HostedVisualTreeRoot Gets the root of the visual tree in the case where the popup is presented using a separate visual tree.
     * @property \Pchp\Core\ClrEvent $TemplateApplied Raised when the control's template is applied.
     */
    /**
     * Configures the position of the popup according to a target control and a set of placement parameters.
     * @param \Avalonia\Controls\Primitives\PopupPositioning\PopupPositionRequest $positionRequest
     * @return void
     */
    public function ConfigurePosition($positionRequest);

    /**
     * Sets the control to display in the popup.
     * @param \Avalonia\Controls\Control $control
     * @return void
     */
    public function SetChild($control);

    /**
     * Shows the popup.
     * @return void
     */
    public function Show();

    /**
     * Hides the popup.
     * @return void
     */
    public function Hide();

    /**
     * Takes focus from any currently focused native control.
     * @return void
     */
    public function TakeFocus();

}
