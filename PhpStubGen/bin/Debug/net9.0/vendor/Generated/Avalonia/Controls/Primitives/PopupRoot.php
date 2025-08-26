<?php
declare(strict_types=1);

namespace Avalonia\Controls\Primitives;

/**
 * Stub generated from .NET type Avalonia.Controls.Primitives.PopupRoot
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The root window of a .
 */
class PopupRoot extends \Avalonia\Controls\WindowBase implements \Avalonia\VisualTree\IHostedVisualTreeRoot, \Avalonia\Controls\Primitives\IPopupHost
{
    /**
     * @var \Avalonia\Platform\IPopupImpl
     * Gets the platform-specific window implementation.
     */
    public $PlatformImpl;

    /**
     * @var \Avalonia\Media\Transform
     * Gets or sets a transform that will be applied to the popup.
     */
    public $Transform;

    /**
     * @var bool
     * Gets or sets a hint to the window manager that a shadow should be added to the popup.
     */
    public $WindowManagerAddShadowHint;

    /**
     * @var \Avalonia\Controls\TopLevel
     */
    public $ParentTopLevel;

    /**
     * @return void
     */
    public function Dispose() {}

    /**
     * @param \Avalonia\Controls\Control $control
     * @return void
     */
    public function SetChild($control) {}

    /**
     * @return void
     */
    public function TakeFocus() {}

    /**
     * @return \Avalonia\Visual
     */
    public function get_Host() {}

    /**
     * @return float
     */
    public function get_Width() {}

    /**
     * @param float $value
     * @return void
     */
    public function set_Width($value) {}

    /**
     * @return float
     */
    public function get_MinWidth() {}

    /**
     * @param float $value
     * @return void
     */
    public function set_MinWidth($value) {}

    /**
     * @return float
     */
    public function get_MaxWidth() {}

    /**
     * @param float $value
     * @return void
     */
    public function set_MaxWidth($value) {}

    /**
     * @return float
     */
    public function get_Height() {}

    /**
     * @param float $value
     * @return void
     */
    public function set_Height($value) {}

    /**
     * @return float
     */
    public function get_MinHeight() {}

    /**
     * @param float $value
     * @return void
     */
    public function set_MinHeight($value) {}

    /**
     * @return float
     */
    public function get_MaxHeight() {}

    /**
     * @param float $value
     * @return void
     */
    public function set_MaxHeight($value) {}

    /**
     * @return \Avalonia\Controls\Presenters\ContentPresenter
     */
    public function get_Presenter() {}

    /**
     * @return bool
     */
    public function get_Topmost() {}

    /**
     * @param bool $value
     * @return void
     */
    public function set_Topmost($value) {}

    /**
     * @return \Avalonia\Media\Transform
     */
    public function get_Transform() {}

    /**
     * @param \Avalonia\Media\Transform $value
     * @return void
     */
    public function set_Transform($value) {}

    /**
     * @return \Avalonia\Visual
     */
    public function get_HostedVisualTreeRoot() {}

    /**
     * Configures the position of the popup according to a target control and a set of placement parameters.
     * @param \Avalonia\Controls\Primitives\PopupPositioning\PopupPositionRequest $positionRequest
     * @return void
     */
    public function ConfigurePosition($positionRequest) {}

    /**
     * Shows the popup.
     * @return void
     */
    public function Show() {}

    /**
     * Hides the popup.
     * @return void
     */
    public function Hide() {}

}
