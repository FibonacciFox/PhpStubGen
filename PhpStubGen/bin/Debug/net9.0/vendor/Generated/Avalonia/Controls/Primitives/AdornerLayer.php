<?php
declare(strict_types=1);

namespace Avalonia\Controls\Primitives;

/**
 * Stub generated from .NET type Avalonia.Controls.Primitives.AdornerLayer
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a surface for showing adorners. Adorners are always on top of the adorned element and are positioned to stay relative to the adorned element.
 */
class AdornerLayer extends \Avalonia\Controls\Canvas
{
    /**
     * @param \Avalonia\Visual $adorner
     * @return \Avalonia\Visual
     */
    public static function GetAdornedElement($adorner) {}

    /**
     * @param \Avalonia\Visual $adorner
     * @param \Avalonia\Visual $adorned
     * @return void
     */
    public static function SetAdornedElement($adorner, $adorned) {}

    /**
     * @param \Avalonia\Visual $visual
     * @return \Avalonia\Controls\Primitives\AdornerLayer
     */
    public static function GetAdornerLayer($visual) {}

    /**
     * @param \Avalonia\Visual $adorner
     * @return bool
     */
    public static function GetIsClipEnabled($adorner) {}

    /**
     * @param \Avalonia\Visual $adorner
     * @param bool $isClipEnabled
     * @return void
     */
    public static function SetIsClipEnabled($adorner, $isClipEnabled) {}

    /**
     * @param \Avalonia\Visual $visual
     * @return \Avalonia\Controls\Control
     */
    public static function GetAdorner($visual) {}

    /**
     * @param \Avalonia\Visual $visual
     * @param \Avalonia\Controls\Control $adorner
     * @return void
     */
    public static function SetAdorner($visual, $adorner) {}

}
