<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Emit;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Emit.SemanticEdit
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Describes a symbol edit between two compilations. For example, an addition of a method, an update of a method, removal of a type, etc.
 */
class SemanticEdit extends \System\ValueType
{
    /**
     * @var \Microsoft\CodeAnalysis\Emit\SemanticEditKind
     * The type of edit.
     */
    public $Kind;

    /**
     * @var \Microsoft\CodeAnalysis\ISymbol
     * The symbol from the earlier compilation, or null if the edit represents an addition.
     */
    public $OldSymbol;

    /**
     * @var \Microsoft\CodeAnalysis\ISymbol
     * The symbol from the later compilation, or null if the edit represents a deletion.
     */
    public $NewSymbol;

    /**
     * @var bool
     * True if the edit is an update of the active method and local values should be preserved; false otherwise.
     */
    public $PreserveLocalVariables;

    /**
     * @method bool Equals(\Microsoft\CodeAnalysis\Emit\SemanticEdit $other)
     */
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
