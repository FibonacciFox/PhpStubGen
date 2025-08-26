<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\FlowAnalysis;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.FlowAnalysis.CallInfo
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Used by analysis of routine in case we know additional information about called context.
 */
class CallInfo extends \System\ValueType
{
    /**
     * @var int
     * Gets known parameters count. If call info is empty, the method gets -1.
     */
    public $ParametersCount;

    /**
     * Gets actual parameter type if provided. Otherwise void.
     * @param \Pchp\CodeAnalysis\FlowAnalysis\TypeRefContext $ctx Target type context.
     * @param int $index Index of parameter.
     * @return \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask Type mask of the parameter or void.
     */
    public function GetParamType($ctx, $index) {}

    /**
     * Gets actual lates static bind type (type of static) if provided. Otherwise void.
     * @param \Pchp\CodeAnalysis\FlowAnalysis\TypeRefContext $ctx Target type context.
     * @return \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask TYpe mask of static in given context or void.
     */
    public function GetLateStaticBindType($ctx) {}

}
