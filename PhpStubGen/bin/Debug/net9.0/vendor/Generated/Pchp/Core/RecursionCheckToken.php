<?php
declare(strict_types=1);

namespace Pchp\Core;

/**
 * Stub generated from .NET type Pchp.Core.Context.RecursionCheckToken
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class RecursionCheckToken extends \System\ValueType implements \System\IDisposable
{
    /**
     * @var bool
     * Gets value indicating whether the key is in recursion.
     */
    public $IsInRecursion;

    /**
     * Exits recursion check. Must be called once.
     * @return void
     */
    public function Dispose() {}

}
