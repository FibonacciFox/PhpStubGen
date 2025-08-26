<?php
declare(strict_types=1);

namespace Avalonia\Markup\Xaml\Styling;

/**
 * Stub generated from .NET type Avalonia.Markup.Xaml.Styling.ResourceInclude
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Loads a resource dictionary from a specified URL.
 */
class ResourceInclude implements \Avalonia\Controls\IThemeVariantProvider
{
    /**
     * @var \Avalonia\Controls\IResourceDictionary
     * Gets the loaded resource dictionary.
     */
    public $Loaded;

    /**
     * @var \Avalonia\Controls\IResourceHost
     */
    public $Owner;

    /**
     * @var \System\Uri
     * Gets or sets the source URL.
     */
    public $Source;

    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->OwnerChanged->add(callable $callback);
     */
    public $OwnerChanged;

    /**
     * @return \Avalonia\Styling\ThemeVariant
     */
    public function get_Key() {}

    /**
     * @param \Avalonia\Styling\ThemeVariant $value
     * @return void
     */
    public function set_Key($value) {}

}
