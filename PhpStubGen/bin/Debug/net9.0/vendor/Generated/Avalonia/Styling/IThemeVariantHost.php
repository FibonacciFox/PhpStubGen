<?php
declare(strict_types=1);

namespace Avalonia\Styling;

/**
 * Stub generated from .NET type Avalonia.Styling.IThemeVariantHost
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Interface for the host element with a theme variant.
 */
interface IThemeVariantHost extends \Avalonia\Controls\IResourceHost
{
    /**
     * @property \Avalonia\Styling\ThemeVariant $ActualThemeVariant Gets the UI theme that is currently used by the element, which might be different than the RequestedThemeVariantProperty.
     * @property \Pchp\Core\ClrEvent $ActualThemeVariantChanged Raised when the theme variant is changed on the element or an ancestor of the element.
     */
}
