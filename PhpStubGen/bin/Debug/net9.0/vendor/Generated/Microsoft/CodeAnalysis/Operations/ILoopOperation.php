<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Operations;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Operations.ILoopOperation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a loop operation.  Current usage: (1) C# 'while', 'for', 'foreach' and 'do' loop statements (2) VB 'While', 'ForTo', 'ForEach', 'Do While' and 'Do Until' loop statements
 */
interface ILoopOperation extends \Microsoft\CodeAnalysis\IOperation
{
    /**
     * @property \Microsoft\CodeAnalysis\Operations\LoopKind $LoopKind Kind of the loop.
     * @property \Microsoft\CodeAnalysis\IOperation $Body Body of the loop.
     * @property \Microsoft\CodeAnalysis\ILabelSymbol $ContinueLabel Loop continue label.
     * @property \Microsoft\CodeAnalysis\ILabelSymbol $ExitLabel Loop exit/break label.
     */
}
