<?php
declare(strict_types=1);

namespace Avalonia\LogicalTree;

/**
 * Stub generated from .NET type Avalonia.LogicalTree.LogicalExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides extension methods for working with the logical tree.
 */
abstract class LogicalExtensions
{
    /**
     * Gets the logical parent of an .
     * @param \Avalonia\LogicalTree\ILogical $logical The logical.
     * @return \Avalonia\LogicalTree\ILogical The parent, or null if the logical is unparented.
     */
    public static function GetLogicalParent($logical) {}

    /**
     * Tests whether an  is an ancestor of another logical.
     * @param \Avalonia\LogicalTree\ILogical $logical The logical.
     * @param \Avalonia\LogicalTree\ILogical $target The potential descendant.
     * @return bool True if  is an ancestor of ; otherwise false.
     */
    public static function IsLogicalAncestorOf($logical, $target) {}

}
