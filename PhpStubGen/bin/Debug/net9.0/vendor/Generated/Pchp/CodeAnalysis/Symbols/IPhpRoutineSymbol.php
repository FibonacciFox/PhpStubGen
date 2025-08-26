<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\Symbols;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.Symbols.IPhpRoutineSymbol
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A symbol representing PHP routine (function or method) in CLR.
 */
interface IPhpRoutineSymbol extends \Microsoft\CodeAnalysis\IMethodSymbol, \Pchp\CodeAnalysis\Symbols\IPhpValue
{
    /**
     * @property bool $CastToFalse Gets value indicating whether CastToFalseAttribute applies to this routine and null reference or negative number must be converted to false.
     * @property bool $IsInitFieldsOnly Gets value indicating the .ctor only initializes fields, and does not call __construct. Applicable only to instance constructors.
     * @property \Pchp\CodeAnalysis\Semantics\Graph\ControlFlowGraph $ControlFlowGraph For source routines, gets their control flow graph. Can be null for routines from PE.
     * @property string $RoutineName Gets a global function and a method name, otherwise an empty string.
     * @property bool $IsGlobalScope Gets value indicating the routine represents a global code.
     */
}
