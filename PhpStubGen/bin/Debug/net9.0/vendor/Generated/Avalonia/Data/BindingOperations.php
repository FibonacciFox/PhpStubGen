<?php
declare(strict_types=1);

namespace Avalonia\Data;

/**
 * Stub generated from .NET type Avalonia.Data.BindingOperations
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class BindingOperations
{
    /**
     * @method \System\IDisposable Apply(\Avalonia\AvaloniaObject $target, \Avalonia\AvaloniaProperty $property, \Avalonia\Data\InstancedBinding $binding, \System\Object $anchor)
     */
    /**
     * Applies an  a property on an .
     * @param \Avalonia\AvaloniaObject $target The target object.
     * @param \Avalonia\AvaloniaProperty $property The property to bind.
     * @param \Avalonia\Data\InstancedBinding $binding The instanced binding.
     * @return \System\IDisposable An  which can be used to cancel the binding.
     */
    public static function Apply($target, $property, $binding) {}

    /**
     * Retrieves the  that is currently active on the specified property.
     * @param \Avalonia\AvaloniaObject $target The  from which to retrieve the binding expression.
     * @param \Avalonia\AvaloniaProperty $property The binding target property from which to retrieve the binding expression.
     * @return \Avalonia\Data\BindingExpressionBase The  object that is active on the given property or null if no binding expression is active on the given property.
     */
    public static function GetBindingExpressionBase($target, $property) {}

}
