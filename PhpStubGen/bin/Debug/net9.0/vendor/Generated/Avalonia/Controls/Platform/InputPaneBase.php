<?php
declare(strict_types=1);

namespace Avalonia\Controls\Platform;

/**
 * Stub generated from .NET type Avalonia.Controls.Platform.InputPaneBase
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class InputPaneBase implements \Avalonia\Controls\Platform\IInputPane
{
    /**
     * @var \Avalonia\Controls\Platform\InputPaneState
     */
    public $State;

    /**
     * @var \Avalonia\Rect
     */
    public $OccludedRect;

    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->StateChanged->add(callable $callback);
     */
    public $StateChanged;

    /**
     * @return \Avalonia\Controls\Platform\InputPaneState
     */
    public function get_State() {}

    /**
     * @return \Avalonia\Rect
     */
    public function get_OccludedRect() {}

}
