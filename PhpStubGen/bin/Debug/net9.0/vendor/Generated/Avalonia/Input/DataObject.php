<?php
declare(strict_types=1);

namespace Avalonia\Input;

/**
 * Stub generated from .NET type Avalonia.Input.DataObject
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Specific and mutable implementation of the IDataObject interface.
 */
class DataObject implements \Avalonia\Input\IDataObject
{
    /**
     * @param string $dataFormat
     * @return bool
     */
    public function Contains($dataFormat) {}

    /**
     * @param string $dataFormat
     * @return \System\Object
     */
    public function Get($dataFormat) {}

    /**
     * Sets a value to the internal store of the data object with  as a key.
     * @param string $dataFormat
     * @param \System\Object $value
     * @return void
     */
    public function Set($dataFormat, $value) {}

}
