<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\FlowAnalysis;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.FlowAnalysis.FlowContext
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Manages context of local variables, their merged type and return value type.
 */
class FlowContext
{
    /**
     * @var \Pchp\CodeAnalysis\FlowAnalysis\TypeRefContext
     * Associated type context.
     */
    public $TypeRefContext;

    /**
     * Gets index of variable within the context.
     * @param \Devsense\PHP\Syntax\VariableName $name
     * @return \Pchp\CodeAnalysis\FlowAnalysis\VariableHandle
     */
    public function GetVarIndex($name) {}

    /**
     * @param int $varindex
     * @return void
     */
    public function SetReference($varindex) {}

    /**
     * Gets value indicating whether given variable might be a reference.
     * @param int $varindex
     * @return bool
     */
    public function IsReference($varindex) {}

    /**
     * @param int $varindex
     * @param \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask $type
     * @return void
     */
    public function AddVarType($varindex, $type) {}

    /**
     * @param \Devsense\PHP\Syntax\VariableName $name
     * @return \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask
     */
    public function GetVarType($name) {}

    /**
     * Sets specified variable as being used.
     * @param int $varindex
     * @return void
     */
    public function SetUsed($varindex) {}

    /**
     * Marks all local variables as used.
     * @return void
     */
    public function SetAllUsed() {}

    /**
     * @param int $varindex
     * @return bool
     */
    public function IsUsed($varindex) {}

    /**
     * Discard the current flow analysis information, should be called whenever the routine is transformed.
     * @return void
     */
    public function InvalidateAnalysis() {}

}
