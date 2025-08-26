<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\FlowAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.FlowAnalysis.ControlFlowRegion
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Encapsulates information about regions of s in a . Regions can overlap, but never cross each other boundaries.
 */
class ControlFlowRegion
{
    /**
     * @var \Microsoft\CodeAnalysis\FlowAnalysis\ControlFlowRegionKind
     * Region's kind
     */
    public $Kind;

    /**
     * @var \Microsoft\CodeAnalysis\FlowAnalysis\ControlFlowRegion
     * Enclosing region. Null for
     */
    public $EnclosingRegion;

    /**
     * @var \Microsoft\CodeAnalysis\ITypeSymbol
     * Target exception type for , ,
     */
    public $ExceptionType;

    /**
     * @var int
     * Ordinal () of the first  within the region.
     */
    public $FirstBlockOrdinal;

    /**
     * @var int
     * Ordinal () of the last  within the region.
     */
    public $LastBlockOrdinal;

}
