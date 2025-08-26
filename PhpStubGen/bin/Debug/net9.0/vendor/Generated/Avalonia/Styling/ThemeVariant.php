<?php
declare(strict_types=1);

namespace Avalonia\Styling;

/**
 * Stub generated from .NET type Avalonia.Styling.ThemeVariant
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Specifies a UI theme variant that should be used for the Control and Application types.
 */
class ThemeVariant
{
    /**
     * @var \System\Object
     * Key of the theme variant by which variants are compared.
     */
    public $Key;

    /**
     * @var \Avalonia\Styling\ThemeVariant
     * Reference to a theme variant which should be used, if resource wasn't found for the requested variant.
     */
    public $InheritVariant;

    /**
     * @var \Avalonia\Styling\ThemeVariant
     * Inherit theme variant from the parent. If set on Application, system theme is inherited. Using Default as the ResourceDictionary.Key marks this dictionary as a fallback in case the theme variant or resource key is not found in other theme dictionaries.
     */
    public static $Default;

    /**
     * @var \Avalonia\Styling\ThemeVariant
     * Use the Light theme variant.
     */
    public static $Light;

    /**
     * @var \Avalonia\Styling\ThemeVariant
     * Use the Dark theme variant.
     */
    public static $Dark;

    /**
     * @method bool Equals(\System\Object $obj)
     */
    /**
     * @return string
     */
    public function ToString() {}

    /**
     * @return int
     */
    public function GetHashCode() {}

    /**
     * @param \Avalonia\Styling\ThemeVariant $other
     * @return bool
     */
    public function Equals($other) {}

    /**
     * @return \Avalonia\Styling\ThemeVariant
     */
    public function _Clone__() {}

}
