<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\Semantics\Graph;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.Semantics.Graph.GraphRewriter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Enables to transform a  in a straightforward manner.
 */
class GraphRewriter extends \Pchp\CodeAnalysis\Semantics\Graph\GraphUpdater
{
    /**
     * @var int
     */
    public $ExploredColor;

    /**
     * @var int
     */
    public $ChangedColor;

    /**
     * @var int
     */
    public $RepairedColor;

    /**
     * @param \Pchp\CodeAnalysis\Semantics\Graph\ControlFlowGraph $x
     * @return \System\Object
     */
    public function VisitCFG($x) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\Graph\BoundBlock $x
     * @return \System\Object
     */
    public function VisitCFGBlock($x) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\Graph\StartBlock $x
     * @return \System\Object
     */
    public function VisitCFGStartBlock($x) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\Graph\ExitBlock $x
     * @return \System\Object
     */
    public function VisitCFGExitBlock($x) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\Graph\CatchBlock $x
     * @return \System\Object
     */
    public function VisitCFGCatchBlock($x) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\Graph\CaseBlock $x
     * @return \System\Object
     */
    public function VisitCFGCaseBlock($x) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\Graph\BoundBlock $x
     * @return \Pchp\CodeAnalysis\Semantics\Graph\BoundBlock
     */
    public function OnVisitCFGBlock($x) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\Graph\StartBlock $x
     * @return \Pchp\CodeAnalysis\Semantics\Graph\StartBlock
     */
    public function OnVisitCFGStartBlock($x) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\Graph\ExitBlock $x
     * @return \Pchp\CodeAnalysis\Semantics\Graph\ExitBlock
     */
    public function OnVisitCFGExitBlock($x) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\Graph\CatchBlock $x
     * @return \Pchp\CodeAnalysis\Semantics\Graph\CatchBlock
     */
    public function OnVisitCFGCatchBlock($x) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\Graph\CaseBlock $x
     * @return \Pchp\CodeAnalysis\Semantics\Graph\CaseBlock
     */
    public function OnVisitCFGCaseBlock($x) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\Graph\SimpleEdge $x
     * @return \System\Object
     */
    public function VisitCFGSimpleEdge($x) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\Graph\LeaveEdge $x
     * @return \System\Object
     */
    public function VisitCFGLeaveEdge($x) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\Graph\ConditionalEdge $x
     * @return \System\Object
     */
    public function VisitCFGConditionalEdge($x) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\Graph\TryCatchEdge $x
     * @return \System\Object
     */
    public function VisitCFGTryCatchEdge($x) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\Graph\ForeachEnumereeEdge $x
     * @return \System\Object
     */
    public function VisitCFGForeachEnumereeEdge($x) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\Graph\ForeachMoveNextEdge $x
     * @return \System\Object
     */
    public function VisitCFGForeachMoveNextEdge($x) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\Graph\SwitchEdge $x
     * @return \System\Object
     */
    public function VisitCFGSwitchEdge($x) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundLiteral $x
     * @return \System\Object
     */
    public function VisitLiteral($x) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundCopyValue $x
     * @return \System\Object
     */
    public function VisitCopyValue($x) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundArgument $x
     * @return \System\Object
     */
    public function VisitArgument($x) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundRoutineName $x
     * @return \System\Object
     */
    public function VisitRoutineName($x) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundGlobalFunctionCall $x
     * @return \System\Object
     */
    public function VisitGlobalFunctionCall($x) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundInstanceFunctionCall $x
     * @return \System\Object
     */
    public function VisitInstanceFunctionCall($x) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundStaticFunctionCall $x
     * @return \System\Object
     */
    public function VisitStaticFunctionCall($x) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundEcho $x
     * @return \System\Object
     */
    public function VisitEcho($x) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundConcatEx $x
     * @return \System\Object
     */
    public function VisitConcat($x) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundNewEx $x
     * @return \System\Object
     */
    public function VisitNew($x) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundIncludeEx $x
     * @return \System\Object
     */
    public function VisitInclude($x) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundExitEx $x
     * @return \System\Object
     */
    public function VisitExit($x) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundAssertEx $x
     * @return \System\Object
     */
    public function VisitAssert($x) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundBinaryEx $x
     * @return \System\Object
     */
    public function VisitBinaryExpression($x) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundUnaryEx $x
     * @return \System\Object
     */
    public function VisitUnaryExpression($x) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundConversionEx $x
     * @return \System\Object
     */
    public function VisitConversion($x) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundIncDecEx $x
     * @return \System\Object
     */
    public function VisitIncDec($x) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundConditionalEx $x
     * @return \System\Object
     */
    public function VisitConditional($x) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundAssignEx $x
     * @return \System\Object
     */
    public function VisitAssign($x) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundCompoundAssignEx $x
     * @return \System\Object
     */
    public function VisitCompoundAssign($x) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundVariableName $x
     * @return \System\Object
     */
    public function VisitVariableName($x) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundVariableRef $x
     * @return \System\Object
     */
    public function VisitVariableRef($x) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundTemporalVariableRef $x
     * @return \System\Object
     */
    public function VisitTemporalVariableRef($x) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundListEx $x
     * @return \System\Object
     */
    public function VisitList($x) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundFieldRef $x
     * @return \System\Object
     */
    public function VisitFieldRef($x) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundArrayEx $x
     * @return \System\Object
     */
    public function VisitArray($x) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundArrayItemEx $x
     * @return \System\Object
     */
    public function VisitArrayItem($x) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundArrayItemOrdEx $x
     * @return \System\Object
     */
    public function VisitArrayItemOrd($x) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundInstanceOfEx $x
     * @return \System\Object
     */
    public function VisitInstanceOf($x) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundGlobalConst $x
     * @return \System\Object
     */
    public function VisitGlobalConstUse($x) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundGlobalConstDeclStatement $x
     * @return \System\Object
     */
    public function VisitGlobalConstDecl($x) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundPseudoConst $x
     * @return \System\Object
     */
    public function VisitPseudoConstUse($x) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundPseudoClassConst $x
     * @return \System\Object
     */
    public function VisitPseudoClassConstUse($x) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundIsEmptyEx $x
     * @return \System\Object
     */
    public function VisitIsEmpty($x) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundIsSetEx $x
     * @return \System\Object
     */
    public function VisitIsSet($x) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundOffsetExists $x
     * @return \System\Object
     */
    public function VisitOffsetExists($x) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundTryGetItem $x
     * @return \System\Object
     */
    public function VisitTryGetItem($x) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundLambda $x
     * @return \System\Object
     */
    public function VisitLambda($x) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundThrowExpression $x
     * @return \System\Object
     */
    public function VisitThrow($x) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundEvalEx $x
     * @return \System\Object
     */
    public function VisitEval($x) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundYieldEx $x
     * @return \System\Object
     */
    public function VisitYieldEx($x) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundYieldFromEx $x
     * @return \System\Object
     */
    public function VisitYieldFromEx($x) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundUnset $x
     * @return \System\Object
     */
    public function VisitUnset($x) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundEmptyStatement $x
     * @return \System\Object
     */
    public function VisitEmptyStatement($x) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\Graph\BoundBlock $x
     * @return \System\Object
     */
    public function VisitBlockStatement($x) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundExpressionStatement $x
     * @return \System\Object
     */
    public function VisitExpressionStatement($x) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundReturnStatement $x
     * @return \System\Object
     */
    public function VisitReturn($x) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundFunctionDeclStatement $x
     * @return \System\Object
     */
    public function VisitFunctionDeclaration($x) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundTypeDeclStatement $x
     * @return \System\Object
     */
    public function VisitTypeDeclaration($x) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundGlobalVariableStatement $x
     * @return \System\Object
     */
    public function VisitGlobalStatement($x) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundStaticVariableStatement $x
     * @return \System\Object
     */
    public function VisitStaticStatement($x) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundYieldStatement $x
     * @return \System\Object
     */
    public function VisitYieldStatement($x) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundDeclareStatement $x
     * @return \System\Object
     */
    public function VisitDeclareStatement($x) {}

    /**
     * @return \System\Type
     */
    public function GetType() {}

    /**
     * @return string
     */
    public function ToString() {}

    /**
     * @param \System\Object $obj
     * @return bool
     */
    public function Equals($obj) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

}
