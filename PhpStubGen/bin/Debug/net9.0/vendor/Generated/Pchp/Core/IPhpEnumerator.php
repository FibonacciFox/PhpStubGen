<?php
declare(strict_types=1);

namespace Pchp\Core;

/**
 * Stub generated from .NET type Pchp.Core.IPhpEnumerator
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents enumerator which
 */
interface IPhpEnumerator
{
    /**
     * @property bool $AtEnd Gets whether the enumeration has ended and the enumerator points behind the last element.
     * @property \Pchp\Core\PhpValue $CurrentValue Gets current unaliased value.
     * @property \Pchp\Core\PhpAlias $CurrentValueAliased Aliases current entry value.
     * @property \Pchp\Core\PhpValue $CurrentKey Gets current key.
     */
    /**
     * Moves the enumerator to the last entry of the dictionary.
     * @return bool Whether the enumerator has been sucessfully moved to the last entry.
     */
    public function MoveLast();

    /**
     * Moves the enumerator to the first entry of the dictionary.
     * @return bool Whether the enumerator has been sucessfully moved to the first entry.
     */
    public function MoveFirst();

    /**
     * Moves the enumerator to the previous entry of the dictionary.
     * @return bool Whether the enumerator has been sucessfully moved to the previous entry.
     */
    public function MovePrevious();

}
