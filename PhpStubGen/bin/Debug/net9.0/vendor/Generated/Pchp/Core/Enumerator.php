<?php
declare(strict_types=1);

namespace Pchp\Core;

/**
 * Stub generated from .NET type Pchp.Core.Context.ConstsMap.Enumerator
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Enumerator traversing all defined constants.
 */
class Enumerator extends \System\ValueType
{
    /**
     * @var \Pchp\Core\Context\ConstantInfo
     */
    public $Current;

    /**
     * @var string
     * Optional condition for the constant. Specified the extension name where the constant must be defined. If specified, user-constants are skipped.
     */
    public $Extension;

    /**
     * @return \Pchp\Core\Context\ConstsMap\Enumerator
     */
    public function GetEnumerator() {}

    /**
     * Reset the enumeration.
     * @return void
     */
    public function Reset() {}

    /**
     * No alloc enumeration over defined constants.
     * @return bool
     */
    public function MoveNext() {}

}
