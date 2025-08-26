<?php
declare(strict_types=1);

namespace Avalonia\Media;

/**
 * Stub generated from .NET type Avalonia.Media.ImmutableExperimentalAcrylicMaterial
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class ImmutableExperimentalAcrylicMaterial extends \System\ValueType implements \Avalonia\Media\IExperimentalAcrylicMaterial
{
    /**
     * @var \Avalonia\Media\AcrylicBackgroundSource
     */
    public $BackgroundSource;

    /**
     * @var \Avalonia\Media\Color
     */
    public $TintColor;

    /**
     * @var \Avalonia\Media\Color
     */
    public $MaterialColor;

    /**
     * @var float
     */
    public $TintOpacity;

    /**
     * @var \Avalonia\Media\Color
     */
    public $FallbackColor;

    /**
     * @method bool Equals(\System\Object $obj)
     */
    /**
     * @param \Avalonia\Media\ImmutableExperimentalAcrylicMaterial $other
     * @return bool
     */
    public function Equals($other) {}

    /**
     * @return \Avalonia\Media\Color
     */
    public function GetEffectiveTintColor() {}

    /**
     * @return int
     */
    public function GetHashCode() {}

    /**
     * @return \Avalonia\Media\AcrylicBackgroundSource
     */
    public function get_BackgroundSource() {}

    /**
     * @return \Avalonia\Media\Color
     */
    public function get_TintColor() {}

    /**
     * @return float
     */
    public function get_TintOpacity() {}

    /**
     * @return \Avalonia\Media\Color
     */
    public function get_MaterialColor() {}

    /**
     * @return \Avalonia\Media\Color
     */
    public function get_FallbackColor() {}

}
