<?php
declare(strict_types=1);

namespace Avalonia\Data;

/**
 * Stub generated from .NET type Avalonia.Data.BindingExpressionBase
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class BindingExpressionBase implements \System\IDisposable, \Avalonia\Styling\ISetterInstance
{
    /**
     * @return void
     */
    public function Dispose() {}

    /**
     * Sends the current binding target value to the binding source property in or  bindings.
     * @return void
     */
    public function UpdateSource() {}

    /**
     * Forces a data transfer from the binding source to the binding target.
     * @return void
     */
    public function UpdateTarget() {}

}
