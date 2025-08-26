<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.VariableNameRef
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a variable name and its position within AST.
 */
class VariableNameRef extends \System\ValueType
{
    /**
     * @var \Devsense\PHP\Text\Span
     * Position of the name.
     */
    public $Span;

    /**
     * @var \Devsense\PHP\Syntax\VariableName
     * Variable name.
     */
    public $Name;

    /**
     * @var bool
     * Gets value indicating the value is not empty.
     */
    public $HasValue;

    /**
     * @method bool Equals(\Devsense\PHP\Syntax\VariableName $other)
     * @method bool Equals(string $other)
     */
    /**
     * @return string
     */
    public function ToString() {}

    /**
     * @param \System\Object $obj
     * @return bool
     */
    public function Equals($obj) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

}
