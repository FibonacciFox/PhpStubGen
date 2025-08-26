<?php
declare(strict_types=1);

namespace Avalonia\Input;

/**
 * Stub generated from .NET type Avalonia.Input.IDataObject
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Interface to access information about the data of a drag-and-drop operation.
 */
interface IDataObject
{
    /**
     * Checks whether a given DataFormat is present in this object
     * @param string $dataFormat
     * @return bool
     */
    public function Contains($dataFormat);

    /**
     * Tries to get the data of the given DataFormat.
     * @param string $dataFormat
     * @return \System\Object Object data. If format isn't available, returns null.
     */
    public function Get($dataFormat);

}
