<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.ILocalSymbol
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a local variable in method body.
 */
interface ILocalSymbol extends \Microsoft\CodeAnalysis\ISymbol
{
    /**
     * @property \Microsoft\CodeAnalysis\ITypeSymbol $Type Gets the type of this local variable.
     * @property \Microsoft\CodeAnalysis\NullableAnnotation $NullableAnnotation Gets the top-level nullability of this local variable.
     * @property bool $IsConst Returns true if this local variable was declared as "const" (i.e. is a constant declaration). Also returns true for an enum member.
     * @property bool $IsRef Returns true if this local is a ref local or a ref readonly local. Use  to get more detailed information.
     * @property \Microsoft\CodeAnalysis\RefKind $RefKind Whether the variable is a ref or ref readonly local.
     * @property bool $HasConstantValue Returns false if the local variable wasn't declared as "const", or constant value was omitted or erroneous. True otherwise.
     * @property \System\Object $ConstantValue Gets the constant value of this local variable.
     * @property bool $IsFunctionValue Returns true if this local variable is function return variable whose name is the function's name, whose type is the return type of the function and whose initial value is the default of its type.
     * @property bool $IsFixed Returns true if the local variable is declared with fixed-pointer-initializer (in unsafe context).
     */
}
