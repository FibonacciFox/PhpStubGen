<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\FlowAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.FlowAnalysis.IFlowCaptureOperation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents that an intermediate result is being captured. This node is produced only as part of a .
 */
interface IFlowCaptureOperation extends \Microsoft\CodeAnalysis\IOperation
{
    /**
     * @property \Microsoft\CodeAnalysis\FlowAnalysis\CaptureId $Id An id used to match references to the same intermediate result.
     * @property \Microsoft\CodeAnalysis\IOperation $Value Value to be captured.
     */
}
