<?php
declare(strict_types=1);

namespace Material\Styles\Themes;

/**
 * Stub generated from .NET type Material.Styles.Themes.MaterialThemeBase
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class MaterialThemeBase extends \Avalonia\Styling\Styles
{
    /**
     * @var \Material\Styles\Themes\Base\BaseThemeMode
     */
    public $BaseTheme;

    /**
     * @var \Material\Styles\Themes\Base\BaseThemeMode
     */
    public $ActualBaseTheme;

    /**
     * @var \Material\Styles\Themes\IReadOnlyTheme
     */
    public $CurrentTheme;

    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->ThemeChangedEnd->add(callable $callback);
     */
    public $ThemeChangedEnd;

}
