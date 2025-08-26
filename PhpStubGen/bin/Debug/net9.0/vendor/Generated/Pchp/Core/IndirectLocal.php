<?php
declare(strict_types=1);

namespace Pchp\Core;

/**
 * Stub generated from .NET type Pchp.Core.IndirectLocal
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents access to an unoptimized local variable. - Used for passing unoptimized local/global variables to call sites. - Used for caching lookups to the hashtable. - Used for debugger purposes to reveal unoptimized locals in Watch and Locals window.
 */
class IndirectLocal extends \System\ValueType
{
    /**
     * Gets underlaying value as . Modifies the underlaying table.
     * @return \Pchp\Core\PhpAlias
     */
    public function EnsureAlias() {}

    /**
     * Gets the underlaying value or NULL if value does not exist.
     * @return \Pchp\Core\PhpValue
     */
    public function GetValue() {}

    /**
     * Sets the underlaying value using assignment semantic.
     * @param \Pchp\Core\PhpValue $value
     * @return void
     */
    public function AssignValue($value) {}

    /**
     * @param \Pchp\Core\PhpArray $locals
     * @param string $name
     * @return \Pchp\Core\IndirectLocal
     */
    public static function Create($locals, $name) {}

    /**
     * @return string
     */
    public function ToString() {}

}
