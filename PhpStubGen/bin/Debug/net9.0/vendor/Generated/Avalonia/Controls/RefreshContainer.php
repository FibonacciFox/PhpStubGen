<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.RefreshContainer
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a container control that provides a  and pull-to-refresh functionality for scrollable content.
 */
class RefreshContainer extends \Avalonia\Controls\ContentControl
{
    /**
     * @var \Avalonia\Controls\RefreshVisualizer
     * Gets or sets the  for this container.
     */
    public $Visualizer;

    /**
     * @var \Avalonia\Input\PullDirection
     * Gets or sets a value that specifies the direction to pull to initiate a refresh.
     */
    public $PullDirection;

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
