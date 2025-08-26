<?php
declare(strict_types=1);

namespace Avalonia\Remote\Protocol\Input;

/**
 * Stub generated from .NET type Avalonia.Remote.Protocol.Input.KeyEventMessage
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class KeyEventMessage extends \Avalonia\Remote\Protocol\Input\InputEventMessageBase
{
    /**
     * @var bool
     */
    public $IsDown;

    /**
     * @var \Avalonia\Remote\Protocol\Input\Key
     */
    public $Key;

    /**
     * @var \Avalonia\Remote\Protocol\Input\PhysicalKey
     */
    public $PhysicalKey;

    /**
     * @var string
     */
    public $KeySymbol;

}
