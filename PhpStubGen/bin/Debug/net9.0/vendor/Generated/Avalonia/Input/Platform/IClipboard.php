<?php
declare(strict_types=1);

namespace Avalonia\Input\Platform;

/**
 * Stub generated from .NET type Avalonia.Input.Platform.IClipboard
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IClipboard
{
    /**
     * Stores text data on the Clipboard. The text data to store is specified as a string.
     * @param string $text A string that contains the UnicodeText data to store on the Clipboard.
     * @return \System\Threading\Tasks\Task
     */
    public function SetTextAsync($text);

    /**
     * Clears any data from the system Clipboard.
     * @return \System\Threading\Tasks\Task
     */
    public function ClearAsync();

    /**
     * Places a specified non-persistent data object on the system Clipboard.
     * @param \Avalonia\Input\IDataObject $data A data object (an object that implements ) to place on the system Clipboard.
     * @return \System\Threading\Tasks\Task
     */
    public function SetDataObjectAsync($data);

    /**
     * Permanently adds the data that is on the Clipboard so that it is available after the data's original application closes.
     * @return \System\Threading\Tasks\Task
     */
    public function FlushAsync();

}
