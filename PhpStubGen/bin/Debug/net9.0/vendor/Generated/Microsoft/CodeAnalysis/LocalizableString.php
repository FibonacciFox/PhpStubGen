<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.LocalizableString
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A string that may possibly be formatted differently depending on culture. NOTE: Types implementing  must be serializable.
 */
abstract class LocalizableString implements \System\IFormattable
{
    /**
     * @var \Pchp\Core\ClrEvent
     * Fired when an exception is raised by any of the public methods of . If the exception handler itself throws an exception, that exception is ignored.
     * Use: $hook = $this->OnException->add(callable $callback);
     */
    public $OnException;

    /**
     * @method string ToString(\System\IFormatProvider $formatProvider)
     * @method bool Equals(\Microsoft\CodeAnalysis\LocalizableString $other)
     */
    /**
     * @return string
     */
    public function ToString() {}

    /**
     * @return int
     */
    public function GetHashCode() {}

    /**
     * @param \System\Object $other
     * @return bool
     */
    public function Equals($other) {}

}
