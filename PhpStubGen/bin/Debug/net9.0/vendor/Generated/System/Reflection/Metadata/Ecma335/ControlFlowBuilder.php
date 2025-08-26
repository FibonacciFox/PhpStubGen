<?php
declare(strict_types=1);

namespace System\Reflection\Metadata\Ecma335;

/**
 * Stub generated from .NET type System.Reflection.Metadata.Ecma335.ControlFlowBuilder
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class ControlFlowBuilder
{
    /**
     * @return void
     */
    public function Clear() {}

    /**
     * @param \System\Reflection\Metadata\Ecma335\LabelHandle $tryStart
     * @param \System\Reflection\Metadata\Ecma335\LabelHandle $tryEnd
     * @param \System\Reflection\Metadata\Ecma335\LabelHandle $handlerStart
     * @param \System\Reflection\Metadata\Ecma335\LabelHandle $handlerEnd
     * @return void
     */
    public function AddFinallyRegion($tryStart, $tryEnd, $handlerStart, $handlerEnd) {}

    /**
     * @param \System\Reflection\Metadata\Ecma335\LabelHandle $tryStart
     * @param \System\Reflection\Metadata\Ecma335\LabelHandle $tryEnd
     * @param \System\Reflection\Metadata\Ecma335\LabelHandle $handlerStart
     * @param \System\Reflection\Metadata\Ecma335\LabelHandle $handlerEnd
     * @return void
     */
    public function AddFaultRegion($tryStart, $tryEnd, $handlerStart, $handlerEnd) {}

    /**
     * @param \System\Reflection\Metadata\Ecma335\LabelHandle $tryStart
     * @param \System\Reflection\Metadata\Ecma335\LabelHandle $tryEnd
     * @param \System\Reflection\Metadata\Ecma335\LabelHandle $handlerStart
     * @param \System\Reflection\Metadata\Ecma335\LabelHandle $handlerEnd
     * @param \System\Reflection\Metadata\EntityHandle $catchType
     * @return void
     */
    public function AddCatchRegion($tryStart, $tryEnd, $handlerStart, $handlerEnd, $catchType) {}

    /**
     * @param \System\Reflection\Metadata\Ecma335\LabelHandle $tryStart
     * @param \System\Reflection\Metadata\Ecma335\LabelHandle $tryEnd
     * @param \System\Reflection\Metadata\Ecma335\LabelHandle $handlerStart
     * @param \System\Reflection\Metadata\Ecma335\LabelHandle $handlerEnd
     * @param \System\Reflection\Metadata\Ecma335\LabelHandle $filterStart
     * @return void
     */
    public function AddFilterRegion($tryStart, $tryEnd, $handlerStart, $handlerEnd, $filterStart) {}

}
