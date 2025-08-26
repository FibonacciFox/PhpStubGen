<?php
declare(strict_types=1);

namespace Material\Styles\Builders;

/**
 * Stub generated from .NET type Material.Styles.Builders.FloatingButtonBuilder
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class FloatingButtonBuilder
{
    /**
     * @method \Material\Styles\Builders\FloatingButtonBuilder SetText(\Avalonia\Controls\TextBlock $textBlock)
     * @method \Material\Styles\Builders\FloatingButtonBuilder SetText(\Avalonia\Controls\Control $view)
     */
    /**
     * @param float $spacing
     * @return \Material\Styles\Builders\FloatingButtonBuilder
     */
    public function SetSpacing($spacing = null) {}

    /**
     * @param \Avalonia\Controls\Control $view
     * @return \Material\Styles\Builders\FloatingButtonBuilder
     */
    public function SetIcon($view) {}

    /**
     * @param string $text
     * @return \Material\Styles\Builders\FloatingButtonBuilder
     */
    public function SetText($text) {}

    /**
     * @return \Material\Styles\Controls\FloatingButton
     */
    public function Build() {}

}
