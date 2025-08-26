<?php
declare(strict_types=1);

namespace Pchp\Core\Utilities;

/**
 * Stub generated from .NET type Pchp.Core.Utilities.EmptyPhpEnumerator
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Helper class implementing empty , GC friendly.
 */
class EmptyPhpEnumerator implements \Pchp\Core\IPhpEnumerator
{
    /**
     * @var bool
     */
    public $AtEnd;

    /**
     * @var \Pchp\Core\PhpValue
     */
    public $CurrentValue;

    /**
     * @var \Pchp\Core\PhpAlias
     */
    public $CurrentValueAliased;

    /**
     * @var \Pchp\Core\PhpValue
     */
    public $CurrentKey;

    /**
     * @return void
     */
    public function Dispose() {}

    /**
     * @return bool
     */
    public function MoveFirst() {}

    /**
     * @return bool
     */
    public function MoveLast() {}

    /**
     * @return bool
     */
    public function MoveNext() {}

    /**
     * @return bool
     */
    public function MovePrevious() {}

    /**
     * @return void
     */
    public function Reset() {}

    /**
     * @return bool
     */
    public function get_AtEnd() {}

    /**
     * @return \Pchp\Core\PhpValue
     */
    public function get_CurrentValue() {}

    /**
     * @return \Pchp\Core\PhpAlias
     */
    public function get_CurrentValueAliased() {}

    /**
     * @return \Pchp\Core\PhpValue
     */
    public function get_CurrentKey() {}

}
