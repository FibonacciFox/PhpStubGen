<?php
declare(strict_types=1);

namespace Avalonia\Input;

/**
 * Stub generated from .NET type Avalonia.Input.TappedEventArgs
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class TappedEventArgs extends \Avalonia\Interactivity\RoutedEventArgs
{
    /**
     * @var \Avalonia\Input\IPointer
     */
    public $Pointer;

    /**
     * @var \Avalonia\Input\KeyModifiers
     */
    public $KeyModifiers;

    /**
     * @var int
     */
    public $Timestamp;

    /**
     * @param \Avalonia\Visual $relativeTo
     * @return \Avalonia\Point
     */
    public function GetPosition($relativeTo) {}

}
