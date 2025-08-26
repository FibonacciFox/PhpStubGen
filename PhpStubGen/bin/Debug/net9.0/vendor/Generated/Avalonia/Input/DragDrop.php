<?php
declare(strict_types=1);

namespace Avalonia\Input;

/**
 * Stub generated from .NET type Avalonia.Input.DragDrop
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class DragDrop
{
    /**
     * Gets a value indicating whether the given element can be used as the target of a drag-and-drop operation.
     * @param \Avalonia\Interactivity\Interactive $interactive
     * @return bool
     */
    public static function GetAllowDrop($interactive) {}

    /**
     * Sets a value indicating whether the given interactive can be used as the target of a drag-and-drop operation.
     * @param \Avalonia\Interactivity\Interactive $interactive
     * @param bool $value
     * @return void
     */
    public static function SetAllowDrop($interactive, $value) {}

}
