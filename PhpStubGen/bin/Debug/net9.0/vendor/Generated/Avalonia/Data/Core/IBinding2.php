<?php
declare(strict_types=1);

namespace Avalonia\Data\Core;

/**
 * Stub generated from .NET type Avalonia.Data.Core.IBinding2
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Internal interface for instancing bindings on an .
 */
interface IBinding2 extends \Avalonia\Data\IBinding
{
    /**
     * @param \Avalonia\AvaloniaObject $target
     * @param \Avalonia\AvaloniaProperty $targetProperty
     * @param \System\Object $anchor
     * @return \Avalonia\Data\BindingExpressionBase
     */
    public function Instance($target, $targetProperty, $anchor);

}
