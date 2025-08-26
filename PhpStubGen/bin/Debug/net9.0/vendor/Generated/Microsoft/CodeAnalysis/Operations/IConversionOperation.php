<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Operations;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Operations.IConversionOperation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a type conversion.  Current usage: (1) C# conversion expression. (2) VB conversion expression.
 */
interface IConversionOperation extends \Microsoft\CodeAnalysis\IOperation
{
    /**
     * @property \Microsoft\CodeAnalysis\IOperation $Operand Value to be converted.
     * @property \Microsoft\CodeAnalysis\IMethodSymbol $OperatorMethod Operator method used by the operation, null if the operation does not use an operator method.
     * @property \Microsoft\CodeAnalysis\Operations\CommonConversion $Conversion Gets the underlying common conversion information.
     * @property bool $IsTryCast False if the conversion will fail with a  at runtime if the cast fails. This is true for C#'s as operator and for VB's TryCast operator.
     * @property bool $IsChecked True if the conversion can fail at runtime with an overflow exception. This corresponds to C# checked and unchecked blocks.
     */
}
