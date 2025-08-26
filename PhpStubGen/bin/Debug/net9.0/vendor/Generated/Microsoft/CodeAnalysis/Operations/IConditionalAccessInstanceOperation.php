<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Operations;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Operations.IConditionalAccessInstanceOperation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the value of a conditionally-accessed operation within . For a conditional access operation of the form someExpr?.Member, this operation is used as the InstanceReceiver for the right operation Member. See https://github.com/dotnet/roslyn/issues/21279#issuecomment-323153041 for more details.  Current usage: (1) C# conditional access instance expression. (2) VB conditional access instance expression.
 */
interface IConditionalAccessInstanceOperation extends \Microsoft\CodeAnalysis\IOperation
{
}
