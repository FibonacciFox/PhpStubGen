<?php
declare(strict_types=1);

namespace Avalonia\Rendering;

/**
 * Stub generated from .NET type Avalonia.Rendering.RendererDiagnostics
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Manages configurable diagnostics that can be displayed by a renderer.
 */
class RendererDiagnostics implements \System\ComponentModel\INotifyPropertyChanged
{
    /**
     * @var \Avalonia\Rendering\RendererDebugOverlays
     * Gets or sets which debug overlays are displayed by the renderer.
     */
    public $DebugOverlays;

    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->PropertyChanged->add(callable $callback);
     */
    public $PropertyChanged;

    /**
     * @param \System\ComponentModel\PropertyChangedEventHandler $value
     * @return void
     */
    public function add_PropertyChanged($value) {}

    /**
     * @param \System\ComponentModel\PropertyChangedEventHandler $value
     * @return void
     */
    public function remove_PropertyChanged($value) {}

}
