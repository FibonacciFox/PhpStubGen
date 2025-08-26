<?php
declare(strict_types=1);

namespace Avalonia\Rendering\Composition;

/**
 * Stub generated from .NET type Avalonia.Rendering.Composition.ElementComposition
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Enables access to composition visual objects that back XAML elements in the XAML composition tree.
 */
abstract class ElementComposition
{
    /**
     * Gets CompositionVisual that backs a Visual
     * @param \Avalonia\Visual $visual
     * @return \Avalonia\Rendering\Composition\CompositionVisual
     */
    public static function GetElementVisual($visual) {}

    /**
     * Sets a custom  as the last child of the element’s visual tree.
     * @param \Avalonia\Visual $visual
     * @param \Avalonia\Rendering\Composition\CompositionVisual $compositionVisual
     * @return void
     */
    public static function SetElementChildVisual($visual, $compositionVisual) {}

    /**
     * Retrieves a  object previously set by a call to .
     * @param \Avalonia\Visual $visual
     * @return \Avalonia\Rendering\Composition\CompositionVisual
     */
    public static function GetElementChildVisual($visual) {}

}
