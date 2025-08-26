<?php
declare(strict_types=1);

namespace Avalonia\Remote\Protocol\Viewport;

/**
 * Stub generated from .NET type Avalonia.Remote.Protocol.Viewport.FrameMessage
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class FrameMessage
{
    /**
     * @var int
     */
    public $SequenceId;

    /**
     * @var \Avalonia\Remote\Protocol\Viewport\PixelFormat
     */
    public $Format;

    /**
     * @var array
     */
    public $Data;

    /**
     * @var int
     */
    public $Width;

    /**
     * @var int
     */
    public $Height;

    /**
     * @var int
     */
    public $Stride;

    /**
     * @var float
     */
    public $DpiX;

    /**
     * @var float
     */
    public $DpiY;

}
