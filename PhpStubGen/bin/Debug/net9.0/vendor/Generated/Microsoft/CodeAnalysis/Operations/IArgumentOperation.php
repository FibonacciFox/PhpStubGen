<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Operations;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Operations.IArgumentOperation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an argument to a method invocation.  Current usage: (1) C# argument to an invocation expression, object creation expression, etc. (2) VB argument to an invocation expression, object creation expression, etc.
 */
interface IArgumentOperation extends \Microsoft\CodeAnalysis\IOperation
{
    /**
     * @property \Microsoft\CodeAnalysis\Operations\ArgumentKind $ArgumentKind Kind of argument.
     * @property \Microsoft\CodeAnalysis\IParameterSymbol $Parameter Parameter the argument matches.
     * @property \Microsoft\CodeAnalysis\IOperation $Value Value supplied for the argument.
     * @property \Microsoft\CodeAnalysis\Operations\CommonConversion $InConversion Information of the conversion applied to the argument value passing it into the target method. Applicable only to VB Reference arguments.
     * @property \Microsoft\CodeAnalysis\Operations\CommonConversion $OutConversion Information of the conversion applied to the argument value after the invocation. Applicable only to VB Reference arguments.
     */
}
