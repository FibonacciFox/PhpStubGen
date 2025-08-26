<?php
declare(strict_types=1);

namespace Avalonia\VisualTree;

/**
 * Stub generated from .NET type Avalonia.VisualTree.VisualExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides extension methods for working with the visual tree.
 */
abstract class VisualExtensions
{
    /**
     * Calculates the distance from a visual's ancestor.
     * @param \Avalonia\Visual $visual The visual.
     * @param \Avalonia\Visual $ancestor The ancestor visual.
     * @return int The number of steps from the visual to the ancestor or -1 if is not a descendent of .
     */
    public static function CalculateDistanceFromAncestor($visual, $ancestor) {}

    /**
     * Calculates the distance from a visual's root.
     * @param \Avalonia\Visual $visual The visual.
     * @return int The number of steps from the visual to the root.
     */
    public static function CalculateDistanceFromRoot($visual) {}

    /**
     * Tries to get the first common ancestor of two visuals.
     * @param \Avalonia\Visual $visual The first visual.
     * @param \Avalonia\Visual $target The second visual.
     * @return \Avalonia\Visual The common ancestor, or null if not found.
     */
    public static function FindCommonVisualAncestor($visual, $target) {}

    /**
     * Gets the first visual in the visual tree whose bounds contain a point.
     * @param \Avalonia\Visual $visual The root visual to test.
     * @param \Avalonia\Point $p The point.
     * @return \Avalonia\Visual The visual at the requested point.
     */
    public static function GetVisualAt($visual, $p) {}

    /**
     * Gets the visual parent of an .
     * @param \Avalonia\Visual $visual The visual.
     * @return \Avalonia\Visual The parent, or null if the visual is unparented.
     */
    public static function GetVisualParent($visual) {}

    /**
     * Gets the root visual for an .
     * @param \Avalonia\Visual $visual The visual.
     * @return \Avalonia\Rendering\IRenderRoot The root visual or null if the visual is not rooted.
     */
    public static function GetVisualRoot($visual) {}

    /**
     * Returns a value indicating whether this control is attached to a visual root.
     * @param \Avalonia\Visual $visual
     * @return bool
     */
    public static function IsAttachedToVisualTree($visual) {}

    /**
     * Tests whether an  is an ancestor of another visual.
     * @param \Avalonia\Visual $visual The visual.
     * @param \Avalonia\Visual $target The potential descendant.
     * @return bool True if  is an ancestor of ; otherwise false.
     */
    public static function IsVisualAncestorOf($visual, $target) {}

}
