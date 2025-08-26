<?php
declare(strict_types=1);

namespace Devsense\PHP\Errors;

/**
 * Stub generated from .NET type Devsense.PHP.Errors.ShortPosition
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Position of declarations stored in tables. Used for composing error messages.
 */
class ShortPosition extends \System\ValueType
{
    /**
     * @var bool
     * Tests whether the position is valid.
     */
    public $IsValid;

    /**
     * Returns string representation of the position - "(_line_,_column_)" or empty string for invalid position.
     * @return string
     */
    public function ToString() {}

}
