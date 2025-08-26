<?php
declare(strict_types=1);

namespace Material\Styles\Themes;

/**
 * Stub generated from .NET type Material.Styles.Themes.ResourceDictionaryExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class ResourceDictionaryExtensions
{
    /**
     * @param \Avalonia\Controls\IResourceDictionary $resourceDictionary
     * @param \Material\Styles\Themes\ITheme $theme
     * @return void
     */
    public static function SetTheme($resourceDictionary, $theme) {}

    /**
     * @param \Avalonia\Controls\IResourceDictionary $resourceDictionary
     * @return \Material\Styles\Themes\ITheme
     */
    public static function GetTheme($resourceDictionary) {}

    /**
     * @param \Avalonia\Controls\IResourceDictionary $resourceDictionary
     * @return \Material\Styles\Themes\IThemeManager
     */
    public static function GetThemeManager($resourceDictionary) {}

}
