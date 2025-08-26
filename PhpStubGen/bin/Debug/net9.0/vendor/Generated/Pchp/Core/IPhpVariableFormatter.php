<?php
declare(strict_types=1);

namespace Pchp\Core;

/**
 * Stub generated from .NET type Pchp.Core.IPhpVariableFormatter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides method for serializing a variable into a stream.
 */
interface IPhpVariableFormatter
{
    /**
     * Serializes a  into a string (unicode or binary).
     * @param \Pchp\Core\PhpValue $value Value to be serialized.
     * @return \Pchp\Core\PhpString
     */
    public function Serialize($value);

}
