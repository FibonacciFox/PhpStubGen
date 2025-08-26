<?php
declare(strict_types=1);

namespace Avalonia\Layout;

/**
 * Stub generated from .NET type Avalonia.Layout.LayoutManager
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Manages measuring and arranging of controls.
 */
class LayoutManager implements \Avalonia\Layout\ILayoutManager
{
    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->LayoutUpdated->add(callable $callback);
     */
    public $LayoutUpdated;

    /**
     * @param \Avalonia\Layout\Layoutable $control
     * @return void
     */
    public function InvalidateMeasure($control) {}

    /**
     * @param \Avalonia\Layout\Layoutable $control
     * @return void
     */
    public function InvalidateArrange($control) {}

    /**
     * @return void
     */
    public function ExecuteLayoutPass() {}

    /**
     * @return void
     */
    public function ExecuteInitialLayoutPass() {}

    /**
     * @return void
     */
    public function Dispose() {}

    /**
     * @param \System\EventHandler $value
     * @return void
     */
    public function add_LayoutUpdated($value) {}

    /**
     * @param \System\EventHandler $value
     * @return void
     */
    public function remove_LayoutUpdated($value) {}

    /**
     * Registers a control as wanting to receive effective viewport notifications.
     * @param \Avalonia\Layout\Layoutable $control The control.
     * @return void
     */
    public function RegisterEffectiveViewportListener($control) {}

    /**
     * Registers a control as no longer wanting to receive effective viewport notifications.
     * @param \Avalonia\Layout\Layoutable $control The control.
     * @return void
     */
    public function UnregisterEffectiveViewportListener($control) {}

}
