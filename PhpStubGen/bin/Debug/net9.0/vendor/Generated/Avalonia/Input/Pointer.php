<?php
declare(strict_types=1);

namespace Avalonia\Input;

/**
 * Stub generated from .NET type Avalonia.Input.Pointer
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class Pointer implements \Avalonia\Input\IPointer, \System\IDisposable
{
    /**
     * @var int
     */
    public $Id;

    /**
     * @var \Avalonia\Input\IInputElement
     */
    public $Captured;

    /**
     * @var \Avalonia\Input\PointerType
     */
    public $Type;

    /**
     * @var bool
     */
    public $IsPrimary;

    /**
     * @var bool
     */
    public $IsGestureRecognitionSkipped;

    /**
     * @return int
     */
    public static function GetNextFreeId() {}

    /**
     * @param \Avalonia\Input\IInputElement $control
     * @return void
     */
    public function Capture($control) {}

    /**
     * @return void
     */
    public function Dispose() {}

    /**
     * @return int
     */
    public function get_Id() {}

    /**
     * @return \Avalonia\Input\IInputElement
     */
    public function get_Captured() {}

    /**
     * @return \Avalonia\Input\PointerType
     */
    public function get_Type() {}

    /**
     * @return bool
     */
    public function get_IsPrimary() {}

}
