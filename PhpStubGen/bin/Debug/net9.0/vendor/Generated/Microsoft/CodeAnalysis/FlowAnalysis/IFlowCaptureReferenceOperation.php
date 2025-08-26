<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\FlowAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.FlowAnalysis.IFlowCaptureReferenceOperation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a point of use of an intermediate result captured earlier. The fact of capturing the result is represented by . This node is produced only as part of a .
 */
interface IFlowCaptureReferenceOperation extends \Microsoft\CodeAnalysis\IOperation
{
    /**
     * @property \Microsoft\CodeAnalysis\FlowAnalysis\CaptureId $Id An id used to match references to the same intermediate result.
     */
}
