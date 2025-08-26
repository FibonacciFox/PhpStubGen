<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.RefreshVisualizer
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class RefreshVisualizer extends \Avalonia\Controls\ContentControl
{
    /**
     * @var \Avalonia\Controls\RefreshVisualizerOrientation
     * Gets or sets a value that indicates the orientation of the visualizer.
     */
    public $Orientation;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when an update of the content has been initiated.
     * Use: $hook = $this->RefreshRequested->add(callable $callback);
     */
    public $RefreshRequested;

    /**
     * Initiates an update of the content.
     * @return void
     */
    public function RequestRefresh() {}

}
