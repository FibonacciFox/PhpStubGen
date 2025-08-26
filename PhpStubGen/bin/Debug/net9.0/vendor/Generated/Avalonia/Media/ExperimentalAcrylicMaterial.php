<?php
declare(strict_types=1);

namespace Avalonia\Media;

/**
 * Stub generated from .NET type Avalonia.Media.ExperimentalAcrylicMaterial
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class ExperimentalAcrylicMaterial extends \Avalonia\AvaloniaObject implements \Avalonia\Media\IMutableExperimentalAcrylicMaterial
{
    /**
     * @var \Avalonia\Media\AcrylicBackgroundSource
     * Gets or Sets the BackgroundSource .
     */
    public $BackgroundSource;

    /**
     * @var \Avalonia\Media\Color
     * Gets or Sets the TintColor.
     */
    public $TintColor;

    /**
     * @var float
     * Gets or Sets the Tint Opacity.
     */
    public $TintOpacity;

    /**
     * @var \Avalonia\Media\Color
     * Gets or Sets the Fallback Color. This is used on rendering plaforms that dont support acrylic.
     */
    public $FallbackColor;

    /**
     * @var float
     * Gets or Sets the MaterialOpacity. This makes the material more or less opaque.
     */
    public $MaterialOpacity;

    /**
     * @var float
     * Gets or Sets the PlatformTransparencyCompensationLevel. This value defines the minimum  that can be used. It means material opacity is re-scaled from this value to 1.
     */
    public $PlatformTransparencyCompensationLevel;

    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->Invalidated->add(callable $callback);
     */
    public $Invalidated;

    /**
     * @return \Avalonia\Media\IExperimentalAcrylicMaterial
     */
    public function ToImmutable() {}

}
