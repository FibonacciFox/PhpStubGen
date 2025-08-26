<?php
declare(strict_types=1);

namespace System\Collections;

/**
 * Stub generated from .NET type System.Collections.IList
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IList extends \System\Collections\ICollection
{
    /**
     * @property bool $IsReadOnly
     * @property bool $IsFixedSize
     */
    /**
     * @param \System\Object $value
     * @return int
     */
    public function Add($value);

    /**
     * @param \System\Object $value
     * @return bool
     */
    public function Contains($value);

    /**
     * @return void
     */
    public function Clear();

    /**
     * @param \System\Object $value
     * @return int
     */
    public function IndexOf($value);

    /**
     * @param int $index
     * @param \System\Object $value
     * @return void
     */
    public function Insert($index, $value);

    /**
     * @param \System\Object $value
     * @return void
     */
    public function Remove($value);

    /**
     * @param int $index
     * @return void
     */
    public function RemoveAt($index);

}
