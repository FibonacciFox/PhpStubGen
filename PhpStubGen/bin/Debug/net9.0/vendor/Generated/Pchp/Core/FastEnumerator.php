<?php
declare(strict_types=1);

namespace Pchp\Core;

/**
 * Stub generated from .NET type Pchp.Core.OrderedDictionary.FastEnumerator
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Enumerator not allocating any memory.
 */
class FastEnumerator extends \System\ValueType
{
    /**
     * @var \Pchp\Core\IntStringKey
     * Gets current key.
     */
    public $CurrentKey;

    /**
     * @var \Pchp\Core\PhpAlias
     * Ensures the current entry is wrapped in alias and gets its reference.
     */
    public $CurrentValueAliased;

    /**
     * @var bool
     * Gets value indicating the value is not initialized.
     */
    public $IsDefault;

    /**
     * @var bool
     * Gets value indicating the internal pointer is in bounds.
     */
    public $IsValid;

    /**
     * @var bool
     * Gets value indicating the enumerator reached the end of array.
     */
    public $AtEnd;

    /**
     * Move to the next item.
     * @return bool
     */
    public function MoveNext() {}

    /**
     * Tries to move to a previous item.
     * @return bool
     */
    public function MovePrevious() {}

    /**
     * Moves to the last item.
     * @return bool
     */
    public function MoveLast() {}

    /**
     * Resets the enumeration.
     * @return void
     */
    public function Reset() {}

    /**
     * Deletes current entry. Does not move the internal enumerator.
     * @return void
     */
    public function DeleteCurrent() {}

}
