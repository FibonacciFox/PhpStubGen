<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\Semantics;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.Semantics.BoundVariable
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a variable within routine.
 */
abstract class BoundVariable extends \Pchp\CodeAnalysis\Semantics\BoundOperation
{
    /**
     * @var \Pchp\CodeAnalysis\Symbols\VariableKind
     * Variable kind.
     */
    public $VariableKind;

    /**
     * @var string
     * Name of the variable.
     */
    public $Name;

    /**
     * @var bool
     */
    public $IsInvalid;

    /**
     * @var \Microsoft\CodeAnalysis\SyntaxNode
     */
    public $Syntax;

}
