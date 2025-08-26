<?php
declare(strict_types=1);

namespace Avalonia\Markup\Xaml\MarkupExtensions\CompiledBindings;

/**
 * Stub generated from .NET type Avalonia.Markup.Xaml.MarkupExtensions.CompiledBindings.CompiledBindingPathBuilder
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class CompiledBindingPathBuilder
{
    /**
     * @method \Avalonia\Markup\Xaml\MarkupExtensions\CompiledBindings\CompiledBindingPathBuilder Method(\System\RuntimeMethodHandle $handle, \System\RuntimeTypeHandle $delegateType, bool $acceptsNull)
     */
    /**
     * @return \Avalonia\Markup\Xaml\MarkupExtensions\CompiledBindings\CompiledBindingPathBuilder
     */
    public function Not() {}

    /**
     * @param \System\RuntimeMethodHandle $handle
     * @param \System\RuntimeTypeHandle $delegateType
     * @return \Avalonia\Markup\Xaml\MarkupExtensions\CompiledBindings\CompiledBindingPathBuilder
     */
    public function Method($handle, $delegateType) {}

    /**
     * @return \Avalonia\Markup\Xaml\MarkupExtensions\CompiledBindings\CompiledBindingPathBuilder
     */
    public function Self() {}

    /**
     * @param \System\Type $ancestorType
     * @param int $level
     * @return \Avalonia\Markup\Xaml\MarkupExtensions\CompiledBindings\CompiledBindingPathBuilder
     */
    public function Ancestor($ancestorType, $level) {}

    /**
     * @param \System\Type $ancestorType
     * @param int $level
     * @return \Avalonia\Markup\Xaml\MarkupExtensions\CompiledBindings\CompiledBindingPathBuilder
     */
    public function VisualAncestor($ancestorType, $level) {}

    /**
     * @param \Avalonia\Controls\INameScope $nameScope
     * @param string $name
     * @return \Avalonia\Markup\Xaml\MarkupExtensions\CompiledBindings\CompiledBindingPathBuilder
     */
    public function ElementName($nameScope, $name) {}

    /**
     * @param array $indices
     * @param \System\Type $elementType
     * @return \Avalonia\Markup\Xaml\MarkupExtensions\CompiledBindings\CompiledBindingPathBuilder
     */
    public function ArrayElement($indices, $elementType) {}

    /**
     * @return \Avalonia\Markup\Xaml\MarkupExtensions\CompiledBindings\CompiledBindingPathBuilder
     */
    public function TemplatedParent() {}

    /**
     * @param \System\Object $rawSource
     * @return \Avalonia\Markup\Xaml\MarkupExtensions\CompiledBindings\CompiledBindingPathBuilder
     */
    public function SetRawSource($rawSource) {}

    /**
     * @return \Avalonia\Markup\Xaml\MarkupExtensions\CompiledBindings\CompiledBindingPath
     */
    public function Build() {}

}
