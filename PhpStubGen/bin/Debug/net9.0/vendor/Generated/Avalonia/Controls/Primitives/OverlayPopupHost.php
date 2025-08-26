<?php
declare(strict_types=1);

namespace Avalonia\Controls\Primitives;

/**
 * Stub generated from .NET type Avalonia.Controls.Primitives.OverlayPopupHost
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class OverlayPopupHost extends \Avalonia\Controls\ContentControl implements \Avalonia\Controls\Primitives\IPopupHost, \Avalonia\Controls\Primitives\PopupPositioning\IManagedPopupPositionerPopup, \Avalonia\Input\IInputRoot
{
    /**
     * @var \Avalonia\Visual
     */
    public $HostedVisualTreeRoot;

    /**
     * @var \Avalonia\Media\Transform
     */
    public $Transform;

    /**
     * @param \Avalonia\Controls\Control $control
     * @return void
     */
    public function SetChild($control) {}

    /**
     * @return void
     */
    public function Dispose() {}

    /**
     * @return void
     */
    public function Show() {}

    /**
     * @return void
     */
    public function Hide() {}

    /**
     * @return void
     */
    public function TakeFocus() {}

    /**
     * @param \Avalonia\Visual $target
     * @param \Avalonia\IAvaloniaDependencyResolver $dependencyResolver
     * @return \Avalonia\Controls\Primitives\IPopupHost
     */
    public static function CreatePopupHost($target, $dependencyResolver) {}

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
     * @return \Avalonia\Rect
     */
    public function get_ParentClientAreaScreenGeometry() {}

    /**
     * @return float
     */
    public function get_Scaling() {}

    /**
     * @param \Avalonia\Point $devicePoint
     * @param \Avalonia\Size $virtualSize
     * @return void
     */
    public function MoveAndResize($devicePoint, $virtualSize) {}

    /**
     * @return \Avalonia\Input\IKeyboardNavigationHandler
     */
    public function get_KeyboardNavigationHandler() {}

    /**
     * @return \Avalonia\Input\IFocusManager
     */
    public function get_FocusManager() {}

    /**
     * @return \Avalonia\Platform\IPlatformSettings
     */
    public function get_PlatformSettings() {}

    /**
     * @return \Avalonia\Input\IInputElement
     */
    public function get_PointerOverElement() {}

    /**
     * @param \Avalonia\Input\IInputElement $value
     * @return void
     */
    public function set_PointerOverElement($value) {}

    /**
     * @return bool
     */
    public function get_ShowAccessKeys() {}

    /**
     * @param bool $value
     * @return void
     */
    public function set_ShowAccessKeys($value) {}

}
