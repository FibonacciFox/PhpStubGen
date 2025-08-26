<?php
declare(strict_types=1);

namespace Avalonia\Controls\Primitives;

/**
 * Stub generated from .NET type Avalonia.Controls.Primitives.LightDismissOverlayLayer
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A layer that is used to dismiss a  when the user clicks outside.
 */
class LightDismissOverlayLayer extends \Avalonia\Controls\Border implements \Avalonia\Rendering\ICustomHitTest
{
    /**
     * @var \Avalonia\Input\IInputElement
     */
    public $InputPassThroughElement;

    /**
     * Returns the light dismiss overlay for a specified visual.
     * @param \Avalonia\Visual $visual The visual.
     * @return \Avalonia\Controls\Primitives\LightDismissOverlayLayer The light dismiss overlay, or null if none found.
     */
    public static function GetLightDismissOverlayLayer($visual) {}

    /**
     * @param \Avalonia\Point $point
     * @return bool
     */
    public function HitTest($point) {}

}
