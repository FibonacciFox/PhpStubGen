<?php
declare(strict_types=1);

namespace Material\Styles\Themes;

/**
 * Stub generated from .NET type Material.Styles.Themes.ThemeExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class ThemeExtensions
{
    /**
     * @method \Material\Styles\Themes\Base\BaseThemeMode GetBaseTheme(\Material\Styles\Themes\IReadOnlyTheme $theme)
     */
    /**
     * @param \Material\Styles\Themes\Base\BaseThemeMode $baseThemeMode
     * @return \Material\Styles\Themes\Base\IBaseTheme
     */
    public static function GetBaseTheme($baseThemeMode) {}

    /**
     * @param \Material\Styles\Themes\IReadOnlyTheme $theme
     * @return \Material\Styles\Themes\Base\BaseThemeMode
     */
    public static function GetBaseThemeMode($theme) {}

    /**
     * @param \Material\Styles\Themes\Base\BaseThemeMode $mode
     * @return \Material\Styles\Themes\Base\BaseThemeMode
     */
    public static function Invert($mode) {}

    /**
     * @param \Material\Styles\Themes\ITheme $theme
     * @param \Material\Styles\Themes\Base\IBaseTheme $baseTheme
     * @return \Material\Styles\Themes\ITheme
     */
    public static function SetBaseTheme($theme, $baseTheme) {}

    /**
     * @param \Material\Styles\Themes\ITheme $theme
     * @param \Avalonia\Media\Color $primaryColor
     * @return \Material\Styles\Themes\ITheme
     */
    public static function SetPrimaryColor($theme, $primaryColor) {}

    /**
     * @param \Material\Styles\Themes\ITheme $theme
     * @param \Avalonia\Media\Color $accentColor
     * @return \Material\Styles\Themes\ITheme
     */
    public static function SetSecondaryColor($theme, $accentColor) {}

    /**
     * @param \Material\Styles\Themes\IReadOnlyTheme $readOnlyTheme
     * @return \Material\Styles\Themes\ITheme
     */
    public static function ToMutable($readOnlyTheme) {}

}
