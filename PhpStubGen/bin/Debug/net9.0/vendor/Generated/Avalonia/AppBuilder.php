<?php
declare(strict_types=1);

namespace Avalonia;

/**
 * Stub generated from .NET type Avalonia.AppBuilder
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Initializes platform-specific services for an .
 */
class AppBuilder
{
    /**
     * @var \System\Action
     * Gets or sets a method to call the initialize the runtime platform services (e. g. AssetLoader)
     */
    public $RuntimePlatformServicesInitializer;

    /**
     * @var string
     * Gets the name of the currently selected windowing subsystem.
     */
    public $RuntimePlatformServicesName;

    /**
     * @var \Avalonia\Application
     * Gets the  instance being initialized.
     */
    public $Instance;

    /**
     * @var \System\Type
     * Gets the type of the Instance (even if it's not created yet)
     */
    public $ApplicationType;

    /**
     * @var \System\Action
     * Gets or sets a method to call the initialize the windowing subsystem.
     */
    public $WindowingSubsystemInitializer;

    /**
     * @var string
     * Gets the name of the currently selected windowing subsystem.
     */
    public $WindowingSubsystemName;

    /**
     * @var \System\Action
     * Gets or sets a method to call the initialize the windowing subsystem.
     */
    public $RenderingSubsystemInitializer;

    /**
     * @var string
     * Gets the name of the currently selected rendering subsystem.
     */
    public $RenderingSubsystemName;

    /**
     * @param \Avalonia\AppBuilder\AppMainDelegate $main
     * @param array $args
     * @return void
     */
    public function Start($main, $args) {}

    /**
     * Sets up the platform-specific services for the application, but does not run it.
     * @return \Avalonia\AppBuilder
     */
    public function SetupWithoutStarting() {}

    /**
     * Sets up the platform-specific services for the application and initialized it with a particular lifetime, but does not run it.
     * @param \Avalonia\Controls\ApplicationLifetimes\IApplicationLifetime $lifetime
     * @return \Avalonia\AppBuilder
     */
    public function SetupWithLifetime($lifetime) {}

    /**
     * Specifies a windowing subsystem to use.
     * @param \System\Action $initializer The method to call to initialize the windowing subsystem.
     * @param string $name The name of the windowing subsystem.
     * @return \Avalonia\AppBuilder An  instance.
     */
    public function UseWindowingSubsystem($initializer, $name = null) {}

    /**
     * Specifies a rendering subsystem to use.
     * @param \System\Action $initializer The method to call to initialize the rendering subsystem.
     * @param string $name The name of the rendering subsystem.
     * @return \Avalonia\AppBuilder An  instance.
     */
    public function UseRenderingSubsystem($initializer, $name = null) {}

    /**
     * Specifies a runtime platform subsystem to use.
     * @param \System\Action $initializer The method to call to initialize the runtime platform subsystem.
     * @param string $name The name of the runtime platform subsystem.
     * @return \Avalonia\AppBuilder An  instance.
     */
    public function UseRuntimePlatformSubsystem($initializer, $name = null) {}

    /**
     * Specifies a standard runtime platform subsystem to use.
     * @return \Avalonia\AppBuilder An  instance.
     */
    public function UseStandardRuntimePlatformSubsystem() {}

}
