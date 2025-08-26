<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Operations;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Operations.OperationVisitor
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a  visitor that visits only the single IOperation passed into its Visit method.
 */
abstract class OperationVisitor
{
    /**
     * @param \Microsoft\CodeAnalysis\IOperation $operation
     * @return void
     */
    public function Visit($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\IOperation $operation
     * @return void
     */
    public function DefaultVisit($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IInvalidOperation $operation
     * @return void
     */
    public function VisitInvalid($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IBlockOperation $operation
     * @return void
     */
    public function VisitBlock($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IVariableDeclarationGroupOperation $operation
     * @return void
     */
    public function VisitVariableDeclarationGroup($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\ISwitchOperation $operation
     * @return void
     */
    public function VisitSwitch($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IForEachLoopOperation $operation
     * @return void
     */
    public function VisitForEachLoop($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IForLoopOperation $operation
     * @return void
     */
    public function VisitForLoop($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IForToLoopOperation $operation
     * @return void
     */
    public function VisitForToLoop($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IWhileLoopOperation $operation
     * @return void
     */
    public function VisitWhileLoop($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\ILabeledOperation $operation
     * @return void
     */
    public function VisitLabeled($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IBranchOperation $operation
     * @return void
     */
    public function VisitBranch($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IEmptyOperation $operation
     * @return void
     */
    public function VisitEmpty($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IReturnOperation $operation
     * @return void
     */
    public function VisitReturn($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\ILockOperation $operation
     * @return void
     */
    public function VisitLock($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\ITryOperation $operation
     * @return void
     */
    public function VisitTry($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IUsingOperation $operation
     * @return void
     */
    public function VisitUsing($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IExpressionStatementOperation $operation
     * @return void
     */
    public function VisitExpressionStatement($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\ILocalFunctionOperation $operation
     * @return void
     */
    public function VisitLocalFunction($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IStopOperation $operation
     * @return void
     */
    public function VisitStop($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IEndOperation $operation
     * @return void
     */
    public function VisitEnd($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IRaiseEventOperation $operation
     * @return void
     */
    public function VisitRaiseEvent($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\ILiteralOperation $operation
     * @return void
     */
    public function VisitLiteral($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IConversionOperation $operation
     * @return void
     */
    public function VisitConversion($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IInvocationOperation $operation
     * @return void
     */
    public function VisitInvocation($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IArrayElementReferenceOperation $operation
     * @return void
     */
    public function VisitArrayElementReference($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\ILocalReferenceOperation $operation
     * @return void
     */
    public function VisitLocalReference($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IParameterReferenceOperation $operation
     * @return void
     */
    public function VisitParameterReference($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IFieldReferenceOperation $operation
     * @return void
     */
    public function VisitFieldReference($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IMethodReferenceOperation $operation
     * @return void
     */
    public function VisitMethodReference($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IPropertyReferenceOperation $operation
     * @return void
     */
    public function VisitPropertyReference($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IEventReferenceOperation $operation
     * @return void
     */
    public function VisitEventReference($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IUnaryOperation $operation
     * @return void
     */
    public function VisitUnaryOperator($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IBinaryOperation $operation
     * @return void
     */
    public function VisitBinaryOperator($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IConditionalOperation $operation
     * @return void
     */
    public function VisitConditional($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\ICoalesceOperation $operation
     * @return void
     */
    public function VisitCoalesce($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IAnonymousFunctionOperation $operation
     * @return void
     */
    public function VisitAnonymousFunction($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IObjectCreationOperation $operation
     * @return void
     */
    public function VisitObjectCreation($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\ITypeParameterObjectCreationOperation $operation
     * @return void
     */
    public function VisitTypeParameterObjectCreation($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IArrayCreationOperation $operation
     * @return void
     */
    public function VisitArrayCreation($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IInstanceReferenceOperation $operation
     * @return void
     */
    public function VisitInstanceReference($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IIsTypeOperation $operation
     * @return void
     */
    public function VisitIsType($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IAwaitOperation $operation
     * @return void
     */
    public function VisitAwait($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\ISimpleAssignmentOperation $operation
     * @return void
     */
    public function VisitSimpleAssignment($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\ICompoundAssignmentOperation $operation
     * @return void
     */
    public function VisitCompoundAssignment($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IParenthesizedOperation $operation
     * @return void
     */
    public function VisitParenthesized($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IEventAssignmentOperation $operation
     * @return void
     */
    public function VisitEventAssignment($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IConditionalAccessOperation $operation
     * @return void
     */
    public function VisitConditionalAccess($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IConditionalAccessInstanceOperation $operation
     * @return void
     */
    public function VisitConditionalAccessInstance($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IInterpolatedStringOperation $operation
     * @return void
     */
    public function VisitInterpolatedString($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IAnonymousObjectCreationOperation $operation
     * @return void
     */
    public function VisitAnonymousObjectCreation($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IObjectOrCollectionInitializerOperation $operation
     * @return void
     */
    public function VisitObjectOrCollectionInitializer($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IMemberInitializerOperation $operation
     * @return void
     */
    public function VisitMemberInitializer($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\ICollectionElementInitializerOperation $operation
     * @return void
     */
    public function VisitCollectionElementInitializer($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\INameOfOperation $operation
     * @return void
     */
    public function VisitNameOf($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\ITupleOperation $operation
     * @return void
     */
    public function VisitTuple($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IDynamicObjectCreationOperation $operation
     * @return void
     */
    public function VisitDynamicObjectCreation($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IDynamicMemberReferenceOperation $operation
     * @return void
     */
    public function VisitDynamicMemberReference($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IDynamicInvocationOperation $operation
     * @return void
     */
    public function VisitDynamicInvocation($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IDynamicIndexerAccessOperation $operation
     * @return void
     */
    public function VisitDynamicIndexerAccess($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\ITranslatedQueryOperation $operation
     * @return void
     */
    public function VisitTranslatedQuery($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IDelegateCreationOperation $operation
     * @return void
     */
    public function VisitDelegateCreation($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IDefaultValueOperation $operation
     * @return void
     */
    public function VisitDefaultValue($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\ITypeOfOperation $operation
     * @return void
     */
    public function VisitTypeOf($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\ISizeOfOperation $operation
     * @return void
     */
    public function VisitSizeOf($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IAddressOfOperation $operation
     * @return void
     */
    public function VisitAddressOf($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IIsPatternOperation $operation
     * @return void
     */
    public function VisitIsPattern($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IIncrementOrDecrementOperation $operation
     * @return void
     */
    public function VisitIncrementOrDecrement($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IThrowOperation $operation
     * @return void
     */
    public function VisitThrow($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IDeconstructionAssignmentOperation $operation
     * @return void
     */
    public function VisitDeconstructionAssignment($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IDeclarationExpressionOperation $operation
     * @return void
     */
    public function VisitDeclarationExpression($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IOmittedArgumentOperation $operation
     * @return void
     */
    public function VisitOmittedArgument($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IFieldInitializerOperation $operation
     * @return void
     */
    public function VisitFieldInitializer($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IVariableInitializerOperation $operation
     * @return void
     */
    public function VisitVariableInitializer($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IPropertyInitializerOperation $operation
     * @return void
     */
    public function VisitPropertyInitializer($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IParameterInitializerOperation $operation
     * @return void
     */
    public function VisitParameterInitializer($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IArrayInitializerOperation $operation
     * @return void
     */
    public function VisitArrayInitializer($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IVariableDeclaratorOperation $operation
     * @return void
     */
    public function VisitVariableDeclarator($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IVariableDeclarationOperation $operation
     * @return void
     */
    public function VisitVariableDeclaration($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IArgumentOperation $operation
     * @return void
     */
    public function VisitArgument($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\ICatchClauseOperation $operation
     * @return void
     */
    public function VisitCatchClause($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\ISwitchCaseOperation $operation
     * @return void
     */
    public function VisitSwitchCase($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IDefaultCaseClauseOperation $operation
     * @return void
     */
    public function VisitDefaultCaseClause($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IPatternCaseClauseOperation $operation
     * @return void
     */
    public function VisitPatternCaseClause($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IRangeCaseClauseOperation $operation
     * @return void
     */
    public function VisitRangeCaseClause($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IRelationalCaseClauseOperation $operation
     * @return void
     */
    public function VisitRelationalCaseClause($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\ISingleValueCaseClauseOperation $operation
     * @return void
     */
    public function VisitSingleValueCaseClause($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IInterpolatedStringTextOperation $operation
     * @return void
     */
    public function VisitInterpolatedStringText($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IInterpolationOperation $operation
     * @return void
     */
    public function VisitInterpolation($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IConstantPatternOperation $operation
     * @return void
     */
    public function VisitConstantPattern($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IDeclarationPatternOperation $operation
     * @return void
     */
    public function VisitDeclarationPattern($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\ITupleBinaryOperation $operation
     * @return void
     */
    public function VisitTupleBinaryOperator($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IMethodBodyOperation $operation
     * @return void
     */
    public function VisitMethodBodyOperation($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IConstructorBodyOperation $operation
     * @return void
     */
    public function VisitConstructorBodyOperation($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IDiscardOperation $operation
     * @return void
     */
    public function VisitDiscardOperation($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\FlowAnalysis\IFlowCaptureOperation $operation
     * @return void
     */
    public function VisitFlowCapture($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\FlowAnalysis\IFlowCaptureReferenceOperation $operation
     * @return void
     */
    public function VisitFlowCaptureReference($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\FlowAnalysis\IIsNullOperation $operation
     * @return void
     */
    public function VisitIsNull($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\FlowAnalysis\ICaughtExceptionOperation $operation
     * @return void
     */
    public function VisitCaughtException($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\FlowAnalysis\IStaticLocalInitializationSemaphoreOperation $operation
     * @return void
     */
    public function VisitStaticLocalInitializationSemaphore($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\FlowAnalysis\IFlowAnonymousFunctionOperation $operation
     * @return void
     */
    public function VisitFlowAnonymousFunction($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\ICoalesceAssignmentOperation $operation
     * @return void
     */
    public function VisitCoalesceAssignment($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IRangeOperation $operation
     * @return void
     */
    public function VisitRangeOperation($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IReDimOperation $operation
     * @return void
     */
    public function VisitReDim($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IReDimClauseOperation $operation
     * @return void
     */
    public function VisitReDimClause($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IRecursivePatternOperation $operation
     * @return void
     */
    public function VisitRecursivePattern($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IDiscardPatternOperation $operation
     * @return void
     */
    public function VisitDiscardPattern($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\ISwitchExpressionOperation $operation
     * @return void
     */
    public function VisitSwitchExpression($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\ISwitchExpressionArmOperation $operation
     * @return void
     */
    public function VisitSwitchExpressionArm($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IPropertySubpatternOperation $operation
     * @return void
     */
    public function VisitPropertySubpattern($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IUsingDeclarationOperation $operation
     * @return void
     */
    public function VisitUsingDeclaration($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\INegatedPatternOperation $operation
     * @return void
     */
    public function VisitNegatedPattern($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IBinaryPatternOperation $operation
     * @return void
     */
    public function VisitBinaryPattern($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\ITypePatternOperation $operation
     * @return void
     */
    public function VisitTypePattern($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IRelationalPatternOperation $operation
     * @return void
     */
    public function VisitRelationalPattern($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\IWithOperation $operation
     * @return void
     */
    public function VisitWith($operation) {}

}
