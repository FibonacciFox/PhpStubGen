<?php
declare(strict_types=1);

namespace Avalonia\Input;

/**
 * Stub generated from .NET type Avalonia.Input.DragEventArgs
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class DragEventArgs extends \Avalonia\Interactivity\RoutedEventArgs
{
    /**
     * @var \Avalonia\Input\DragDropEffects
     */
    public $DragEffects;

    /**
     * @var \Avalonia\Input\IDataObject
     */
    public $Data;

    /**
     * @var \Avalonia\Input\KeyModifiers
     */
    public $KeyModifiers;

    /**
     * @param \Avalonia\Visual $relativeTo
     * @return \Avalonia\Point
     */
    public function GetPosition($relativeTo) {}

}
