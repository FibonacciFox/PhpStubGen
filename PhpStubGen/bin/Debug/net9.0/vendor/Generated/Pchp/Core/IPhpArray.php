<?php
declare(strict_types=1);

namespace Pchp\Core;

/**
 * Stub generated from .NET type Pchp.Core.IPhpArray
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The PHP array interface provides operations for an array access.
 */
interface IPhpArray
{
    /**
     * @property int $Count Gets number of items in the collection.
     */
    /**
     * Gets value at given index. Gets void value in case the key is not found.
     * @param \Pchp\Core\IntStringKey $key
     * @return \Pchp\Core\PhpValue
     */
    public function GetItemValue($key);

    /**
     * Sets value at specific index. Value must not be an alias.
     * @param \Pchp\Core\IntStringKey $key
     * @param \Pchp\Core\PhpValue $value
     * @return void
     */
    public function SetItemValue($key, $value);

    /**
     * Writes aliased value at given index.
     * @param \Pchp\Core\IntStringKey $key
     * @param \Pchp\Core\PhpAlias $alias
     * @return void
     */
    public function SetItemAlias($key, $alias);

    /**
     * Add a value to the end of array. Value can be an alias.
     * @param \Pchp\Core\PhpValue $value
     * @return void
     */
    public function AddValue($value);

    /**
     * Removes a value matching given key. In case the value is not found, the method does nothing.
     * @param \Pchp\Core\IntStringKey $key
     * @return void
     */
    public function RemoveKey($key);

    /**
     * Ensures the item at given index is alias.
     * @param \Pchp\Core\IntStringKey $key
     * @return \Pchp\Core\PhpAlias
     */
    public function EnsureItemAlias($key);

    /**
     * Ensures the item at given index is class object.
     * @param \Pchp\Core\IntStringKey $key
     * @return \System\Object
     */
    public function EnsureItemObject($key);

    /**
     * Ensures the item at given index is array.
     * @param \Pchp\Core\IntStringKey $key
     * @return \Pchp\Core\IPhpArray
     */
    public function EnsureItemArray($key);

    /**
     * @method \Pchp\Core\PhpValue GetItemValue(\Pchp\Core\PhpValue $index)
     * @method void SetItemValue(\Pchp\Core\PhpValue $index, \Pchp\Core\PhpValue $value)
     * @method void SetItemAlias(\Pchp\Core\PhpValue $index, \Pchp\Core\PhpAlias $alias)
     * @method void RemoveKey(\Pchp\Core\PhpValue $index)
     */
}
