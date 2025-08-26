<?php
declare(strict_types=1);

namespace Avalonia\Input;

/**
 * Stub generated from .NET type Avalonia.Input.KeyBinding
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class KeyBinding extends \Avalonia\AvaloniaObject
{
    /**
     * @var \System\Windows\Input\ICommand
     */
    public $Command;

    /**
     * @var \System\Object
     */
    public $CommandParameter;

    /**
     * @var \Avalonia\Input\KeyGesture
     */
    public $Gesture;

    /**
     * @param \Avalonia\Input\KeyEventArgs $args
     * @return void
     */
    public function TryHandle($args) {}

}
