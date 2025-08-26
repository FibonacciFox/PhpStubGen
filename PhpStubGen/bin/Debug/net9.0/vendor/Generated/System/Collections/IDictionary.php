<?php
declare(strict_types=1);

namespace System\Collections;

/**
 * Stub generated from .NET type System.Collections.IDictionary
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IDictionary extends \System\Collections\ICollection
{
    /**
     * @property \System\Collections\ICollection $Keys
     * @property \System\Collections\ICollection $Values
     * @property bool $IsReadOnly
     * @property bool $IsFixedSize
     */
    /**
     * @param \System\Object $key
     * @return bool
     */
    public function Contains($key);

    /**
     * @param \System\Object $key
     * @param \System\Object $value
     * @return void
     */
    public function Add($key, $value);

    /**
     * @return void
     */
    public function Clear();

    /**
     * @return \System\Collections\IDictionaryEnumerator
     */
    public function GetEnumerator();

    /**
     * @param \System\Object $key
     * @return void
     */
    public function Remove($key);

}
