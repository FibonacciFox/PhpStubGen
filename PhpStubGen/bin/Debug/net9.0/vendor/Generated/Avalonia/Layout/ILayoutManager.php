<?php
declare(strict_types=1);

namespace Avalonia\Layout;

/**
 * Stub generated from .NET type Avalonia.Layout.ILayoutManager
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Manages measuring and arranging of controls.
 */
interface ILayoutManager extends \System\IDisposable
{
    /**
     * @property \Pchp\Core\ClrEvent $LayoutUpdated Raised when the layout manager completes a layout pass.
     */
    /**
     * Notifies the layout manager that a control requires a measure.
     * @param \Avalonia\Layout\Layoutable $control The control.
     * @return void
     */
    public function InvalidateMeasure($control);

    /**
     * Notifies the layout manager that a control requires an arrange.
     * @param \Avalonia\Layout\Layoutable $control The control.
     * @return void
     */
    public function InvalidateArrange($control);

    /**
     * Executes a layout pass.
     * @return void
     */
    public function ExecuteLayoutPass();

    /**
     * Executes the initial layout pass on a layout root.
     * @return void
     */
    public function ExecuteInitialLayoutPass();

    /**
     * Registers a control as wanting to receive effective viewport notifications.
     * @param \Avalonia\Layout\Layoutable $control The control.
     * @return void
     */
    public function RegisterEffectiveViewportListener($control);

    /**
     * Registers a control as no longer wanting to receive effective viewport notifications.
     * @param \Avalonia\Layout\Layoutable $control The control.
     * @return void
     */
    public function UnregisterEffectiveViewportListener($control);

}
