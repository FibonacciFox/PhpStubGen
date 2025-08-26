<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.ControlFlowAnalysis
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides information about statements which transfer control in and out of a region. This information is returned from a call to .
 */
abstract class ControlFlowAnalysis
{
    /**
     * @var bool
     * Indicates whether a region completes normally. Return true if and only if the end of the last statement in a region is reachable or the region contains no statements.
     */
    public $EndPointIsReachable;

    /**
     * @var bool
     */
    public $StartPointIsReachable;

    /**
     * @var bool
     * Returns true iff analysis was successful.  Analysis can fail if the region does not properly span a single expression, a single statement, or a contiguous series of statements within the enclosing block.
     */
    public $Succeeded;

}
