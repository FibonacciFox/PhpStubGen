<?php
declare(strict_types=1);

namespace Avalonia\Styling;

/**
 * Stub generated from .NET type Avalonia.Styling.Selectors
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Extension methods for .
 */
abstract class Selectors
{
    /**
     * Returns a selector which matches a previous selector's child.
     * @param \Avalonia\Styling\Selector $previous The previous selector.
     * @return \Avalonia\Styling\Selector The selector.
     */
    public static function Child($previous) {}

    /**
     * Returns a selector which matches a control's style class.
     * @param \Avalonia\Styling\Selector $previous The previous selector.
     * @param string $name The name of the style class.
     * @return \Avalonia\Styling\Selector The selector.
     */
    public static function Class($previous, $name) {}

    /**
     * Returns a selector which matches a descendant of a previous selector.
     * @param \Avalonia\Styling\Selector $previous The previous selector.
     * @return \Avalonia\Styling\Selector The selector.
     */
    public static function Descendant($previous) {}

    /**
     * Returns a selector which matches a type or a derived type.
     * @param \Avalonia\Styling\Selector $previous The previous selector.
     * @param \System\Type $type The type.
     * @return \Avalonia\Styling\Selector The selector.
     */
    public static function Is($previous, $type) {}

    /**
     * Returns a selector which matches a control's Name.
     * @param \Avalonia\Styling\Selector $previous The previous selector.
     * @param string $name The name.
     * @return \Avalonia\Styling\Selector The selector.
     */
    public static function Name($previous, $name) {}

    /**
     * @param \Avalonia\Styling\Selector $previous
     * @return \Avalonia\Styling\Selector
     */
    public static function Nesting($previous) {}

    /**
     * Returns a selector which inverts the results of selector argument.
     * @param \Avalonia\Styling\Selector $previous The previous selector.
     * @param \Avalonia\Styling\Selector $argument The selector to be not-ed.
     * @return \Avalonia\Styling\Selector The selector.
     */
    public static function Not($previous, $argument) {}

    /**
     * @param \Avalonia\Styling\Selector $previous
     * @param int $step
     * @param int $offset
     * @return \Avalonia\Styling\Selector The selector.
     */
    public static function NthChild($previous, $step, $offset) {}

    /**
     * @param \Avalonia\Styling\Selector $previous
     * @param int $step
     * @param int $offset
     * @return \Avalonia\Styling\Selector The selector.
     */
    public static function NthLastChild($previous, $step, $offset) {}

    /**
     * Returns a selector which matches a type.
     * @param \Avalonia\Styling\Selector $previous The previous selector.
     * @param \System\Type $type The type.
     * @return \Avalonia\Styling\Selector The selector.
     */
    public static function OfType($previous, $type) {}

    /**
     * Returns a selector which ORs selectors.
     * @param array $selectors The selectors to be OR'd.
     * @return \Avalonia\Styling\Selector The selector.
     */
    public static function Or($selectors) {}

    /**
     * Returns a selector which matches a control with the specified property value.
     * @param \Avalonia\Styling\Selector $previous The previous selector.
     * @param \Avalonia\AvaloniaProperty $property The property.
     * @param \System\Object $value The property value.
     * @return \Avalonia\Styling\Selector The selector.
     */
    public static function PropertyEquals($previous, $property, $value) {}

    /**
     * Returns a selector which enters a lookless control's template.
     * @param \Avalonia\Styling\Selector $previous The previous selector.
     * @return \Avalonia\Styling\Selector The selector.
     */
    public static function Template($previous) {}

}
