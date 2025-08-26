<?php
declare(strict_types=1);

namespace Avalonia;

/**
 * Stub generated from .NET type Avalonia.AvaloniaObjectExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides extension methods for  and related classes.
 */
abstract class AvaloniaObjectExtensions
{
    /**
     * Binds a property on an  to an .
     * @param \Avalonia\AvaloniaObject $target The object.
     * @param \Avalonia\AvaloniaProperty $property The property to bind.
     * @param \Avalonia\Data\IBinding $binding The binding.
     * @param \System\Object $anchor An optional anchor from which to locate required context. When binding to objects that are not in the logical tree, certain types of binding need an anchor into the tree in order to locate named controls or resources. The  parameter can be used to provide this context.
     * @return \System\IDisposable An  which can be used to cancel the binding.
     */
    public static function Bind($target, $property, $binding, $anchor = null) {}

    /**
     * Gets an  base value.
     * @param \Avalonia\AvaloniaObject $target The object.
     * @param \Avalonia\AvaloniaProperty $property The property.
     * @return \System\Object
     */
    public static function GetBaseValue($target, $property) {}

}
