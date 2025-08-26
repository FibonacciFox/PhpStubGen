<?php
declare(strict_types=1);

namespace Avalonia\Input;

/**
 * Stub generated from .NET type Avalonia.Input.IPointerDevice
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IPointerDevice extends \Avalonia\Input\IInputDevice
{
    /**
     * Gets a pointer for specific event args.
     * @param \Avalonia\Input\Raw\RawPointerEventArgs $ev Raw pointer event args associated with the pointer.
     * @return \Avalonia\Input\IPointer The pointer.
     */
    public function TryGetPointer($ev);

}
