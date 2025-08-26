<?php
declare(strict_types=1);

namespace Material\Styles\Themes;

/**
 * Stub generated from .NET type Material.Styles.Themes.ThemeChangedEventArgs
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class ThemeChangedEventArgs extends \System\EventArgs
{
    /**
     * @var \Avalonia\Controls\IResourceDictionary
     */
    public $ResourceDictionary;

    /**
     * @var \Material\Styles\Themes\ITheme
     */
    public $NewTheme;

    /**
     * @var \Material\Styles\Themes\ITheme
     */
    public $OldTheme;

}
