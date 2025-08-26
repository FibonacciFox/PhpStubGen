<?php
declare(strict_types=1);

namespace Material\Styles\Additional\MaterialAnimationAssists;

/**
 * Stub generated from .NET type Material.Styles.Additional.MaterialAnimationAssists.MaterialAnimationAssist
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class MaterialAnimationAssist
{
    /**
     * @param \Avalonia\Animation\Animatable $element
     * @return \Avalonia\Animation\Animation
     */
    public static function GetContinuousAnimation($element) {}

    /**
     * @param \Avalonia\Animation\Animatable $element
     * @param \Avalonia\Animation\Animation $value
     * @return void
     */
    public static function SetContinuousAnimation($element, $value) {}

    /**
     * @param \Avalonia\Animation\Animatable $element
     * @return \Avalonia\Animation\Animation
     */
    public static function GetReverseAfterEndAnimation($element) {}

    /**
     * @param \Avalonia\Animation\Animatable $element
     * @param \Avalonia\Animation\Animation $value
     * @return void
     */
    public static function SetReverseAfterEndAnimation($element, $value) {}

}
