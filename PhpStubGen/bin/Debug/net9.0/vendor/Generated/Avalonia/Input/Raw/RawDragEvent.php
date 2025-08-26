<?php
declare(strict_types=1);

namespace Avalonia\Input\Raw;

/**
 * Stub generated from .NET type Avalonia.Input.Raw.RawDragEvent
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class RawDragEvent extends \Avalonia\Input\Raw\RawInputEventArgs
{
    /**
     * @var \Avalonia\Point
     */
    public $Location;

    /**
     * @var \Avalonia\Input\IDataObject
     */
    public $Data;

    /**
     * @var \Avalonia\Input\DragDropEffects
     */
    public $Effects;

    /**
     * @var \Avalonia\Input\Raw\RawDragEventType
     */
    public $Type;

    /**
     * @var \Avalonia\Input\KeyModifiers
     */
    public $KeyModifiers;

}
