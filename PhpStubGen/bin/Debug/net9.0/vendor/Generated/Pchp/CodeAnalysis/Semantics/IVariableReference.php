<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\Semantics;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.Semantics.IVariableReference
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * An object specifying a reference to a variable, a field, a property, an array item (a value in general). Used by .
 */
interface IVariableReference
{
    /**
     * @property \Pchp\CodeAnalysis\Symbol $Symbol Optional. Gets the referenced symbol.
     * @property \Pchp\CodeAnalysis\Symbols\TypeSymbol $Type Gets native type of the variable.
     * @property bool $HasAddress Gets value indicating the native value can be accessed by address (ref).
     * @property \Pchp\CodeAnalysis\CodeGen\IPlace $Place Optional. Gets  referring to the variable.
     */
    /**
     * Prepare store operation for given access. Returns information on what was loaded onto the stack (receiver).
     * @param \Pchp\CodeAnalysis\CodeGen\CodeGenerator $cg
     * @param \Pchp\CodeAnalysis\Semantics\BoundAccess $access
     * @return \Pchp\CodeAnalysis\Semantics\LhsStack
     */
    public function EmitStorePreamble($cg, $access);

}
