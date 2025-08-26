<?php
declare(strict_types=1);

namespace Avalonia\Data;

/**
 * Stub generated from .NET type Avalonia.Data.IBinding
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Holds a binding that can be applied to a property on an object.
 */
interface IBinding
{
    /**
     * Initiates the binding on a target object.
     * @param \Avalonia\AvaloniaObject $target The target instance.
     * @param \Avalonia\AvaloniaProperty $targetProperty The target property. May be null.
     * @param \System\Object $anchor An optional anchor from which to locate required context. When binding to objects that are not in the logical tree, certain types of binding need an anchor into the tree in order to locate named controls or resources. The  parameter can be used to provide this context.
     * @param bool $enableDataValidation Whether data validation should be enabled.
     * @return \Avalonia\Data\InstancedBinding A  or null if the binding could not be resolved.
     */
    public function Initiate($target, $targetProperty, $anchor = null, $enableDataValidation = null);

}
