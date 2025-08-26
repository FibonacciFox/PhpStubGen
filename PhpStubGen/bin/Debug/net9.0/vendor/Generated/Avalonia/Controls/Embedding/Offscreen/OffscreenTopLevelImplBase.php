<?php
declare(strict_types=1);

namespace Avalonia\Controls\Embedding\Offscreen;

/**
 * Stub generated from .NET type Avalonia.Controls.Embedding.Offscreen.OffscreenTopLevelImplBase
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class OffscreenTopLevelImplBase implements \Avalonia\Platform\ITopLevelImpl
{
    /**
     * @var \Avalonia\Input\IInputRoot
     */
    public $InputRoot;

    /**
     * @var bool
     */
    public $IsDisposed;

    /**
     * @var \Avalonia\Rendering\Composition\Compositor
     */
    public $Compositor;

    /**
     * @var float
     */
    public $DesktopScaling;

    /**
     * @var \Avalonia\Platform\IPlatformHandle
     */
    public $Handle;

    /**
     * @var \Avalonia\Size
     */
    public $ClientSize;

    /**
     * @var float
     */
    public $RenderScaling;

    /**
     * @var \Avalonia\Controls\AcrylicPlatformCompensationLevels
     */
    public $AcrylicCompensationLevels;

    /**
     * @var \System\Action
     */
    public $Closed;

    /**
     * @var \System\Action
     */
    public $LostFocus;

    /**
     * @var \Avalonia\Input\IMouseDevice
     */
    public $MouseDevice;

    /**
     * @var \Avalonia\Controls\WindowTransparencyLevel
     */
    public $TransparencyLevel;

    /**
     * @return void
     */
    public function Dispose() {}

    /**
     * @param \Avalonia\Platform\PlatformThemeVariant $themeVariant
     * @return void
     */
    public function SetFrameThemeVariant($themeVariant) {}

    /**
     * @param \Avalonia\Input\IInputRoot $inputRoot
     * @return void
     */
    public function SetInputRoot($inputRoot) {}

    /**
     * @param \Avalonia\PixelPoint $point
     * @return \Avalonia\Point
     */
    public function PointToClient($point) {}

    /**
     * @param \Avalonia\Point $point
     * @return \Avalonia\PixelPoint
     */
    public function PointToScreen($point) {}

    /**
     * @param \Avalonia\Platform\ICursorImpl $cursor
     * @return void
     */
    public function SetCursor($cursor) {}

    /**
     * @return \Avalonia\Platform\IPopupImpl
     */
    public function CreatePopup() {}

    /**
     * @param \System\Type $featureType
     * @return \System\Object
     */
    public function TryGetFeature($featureType) {}

    /**
     * @return float
     */
    public function get_DesktopScaling() {}

    /**
     * @return \Avalonia\Platform\IPlatformHandle
     */
    public function get_Handle() {}

    /**
     * @return \Avalonia\Size
     */
    public function get_ClientSize() {}

    /**
     * @return float
     */
    public function get_RenderScaling() {}

    /**
     * @return \Avalonia\Rendering\Composition\Compositor
     */
    public function get_Compositor() {}

    /**
     * @return \System\Action
     */
    public function get_Closed() {}

    /**
     * @param \System\Action $value
     * @return void
     */
    public function set_Closed($value) {}

    /**
     * @return \System\Action
     */
    public function get_LostFocus() {}

    /**
     * @param \System\Action $value
     * @return void
     */
    public function set_LostFocus($value) {}

    /**
     * @return \Avalonia\Controls\WindowTransparencyLevel
     */
    public function get_TransparencyLevel() {}

    /**
     * @return \Avalonia\Controls\AcrylicPlatformCompensationLevels
     */
    public function get_AcrylicCompensationLevels() {}

}
