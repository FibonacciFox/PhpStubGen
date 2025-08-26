<?php
declare(strict_types=1);

namespace Avalonia;

/**
 * Stub generated from .NET type Avalonia.Application
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Encapsulates a Avalonia application.
 */
class Application extends \Avalonia\AvaloniaObject implements \Avalonia\IDataContextProvider, \Avalonia\Controls\IGlobalDataTemplates, \Avalonia\Styling\IGlobalStyles, \Avalonia\Styling\IThemeVariantHost, \Avalonia\Controls\IResourceHost2, \Avalonia\Platform\IApplicationPlatformEvents, \Avalonia\Platform\IOptionalFeatureProvider
{
    /**
     * @var \System\Object
     * Gets or sets the Applications's data context.
     */
    public $DataContext;

    /**
     * @var \Avalonia\Styling\ThemeVariant
     */
    public $RequestedThemeVariant;

    /**
     * @var \Avalonia\Styling\ThemeVariant
     */
    public $ActualThemeVariant;

    /**
     * @var \Avalonia\Application
     * Gets the current instance of the  class.
     */
    public static $Current;

    /**
     * @var \Avalonia\Controls\Templates\DataTemplates
     * Gets or sets the application's global data templates.
     */
    public $DataTemplates;

    /**
     * @var \Avalonia\Controls\IResourceDictionary
     * Gets the application's global resource dictionary.
     */
    public $Resources;

    /**
     * @var \Avalonia\Styling\Styles
     * Gets the application's global styles.
     */
    public $Styles;

    /**
     * @var \Avalonia\Controls\ApplicationLifetimes\IApplicationLifetime
     * Application lifetime, use it for things like setting the main window and exiting the app from code Currently supported lifetimes are: - - - -
     */
    public $ApplicationLifetime;

    /**
     * @var \Avalonia\Platform\IPlatformSettings
     * Represents a contract for accessing global platform-specific settings.
     */
    public $PlatformSettings;

    /**
     * @var string
     * Application name to be used for various platform-specific purposes
     */
    public $Name;

    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->ResourcesChanged->add(callable $callback);
     */
    public $ResourcesChanged;

    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->UrlsOpened->add(callable $callback);
     */
    public $UrlsOpened;

    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->ActualThemeVariantChanged->add(callable $callback);
     */
    public $ActualThemeVariantChanged;

    /**
     * Initializes the application by loading XAML etc.
     * @return void
     */
    public function Initialize() {}

    /**
     * Register's the services needed by Avalonia.
     * @return void
     */
    public function RegisterServices() {}

    /**
     * @return void
     */
    public function OnFrameworkInitializationCompleted() {}

    /**
     * Queries for an optional feature.
     * @param \System\Type $featureType Feature type.
     * @return \System\Object
     */
    public function TryGetFeature($featureType) {}

    /**
     * @return \System\Object
     */
    public function get_DataContext() {}

    /**
     * @param \System\Object $value
     * @return void
     */
    public function set_DataContext($value) {}

    /**
     * @return \Avalonia\Styling\ThemeVariant
     */
    public function get_ActualThemeVariant() {}

    /**
     * @param \System\EventHandler $value
     * @return void
     */
    public function add_ActualThemeVariantChanged($value) {}

    /**
     * @param \System\EventHandler $value
     * @return void
     */
    public function remove_ActualThemeVariantChanged($value) {}

    /**
     * @param \Avalonia\Controls\ResourcesChangedToken $token
     * @return void
     */
    public function NotifyHostedResourcesChanged($token) {}

    /**
     * @param array $urls
     * @return void
     */
    public function RaiseUrlsOpened($urls) {}

}
