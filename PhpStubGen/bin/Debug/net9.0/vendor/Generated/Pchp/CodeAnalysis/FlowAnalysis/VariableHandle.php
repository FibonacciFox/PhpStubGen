<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\FlowAnalysis;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.FlowAnalysis.VariableHandle
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a variable in the routine context.
 */
class VariableHandle extends \System\ValueType
{
    /**
     * @var bool
     * Gets value indicating the handle is valid.
     */
    public $IsValid;

    /**
     * @var int
     * Gets or sets internal slot within the locals variable table starting from 0.
     */
    public $Slot;

    /**
     * @var \Devsense\PHP\Syntax\VariableName
     * The variable name.
     */
    public $Name;

    /**
     * @return int
     */
    public function GetHashCode() {}

    /**
     * @param \System\Object $obj
     * @return bool
     */
    public function Equals($obj) {}

}
