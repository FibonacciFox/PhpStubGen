<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast\Serialization;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.Serialization.TreeSerializer
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class TreeSerializer extends \Devsense\PHP\Syntax\TreeVisitor
{
    /**
     * @param \Devsense\PHP\Syntax\Ast\LongIntLiteral $x
     * @return void
     */
    public function VisitLongIntLiteral($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\DoubleLiteral $x
     * @return void
     */
    public function VisitDoubleLiteral($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\StringLiteral $x
     * @return void
     */
    public function VisitStringLiteral($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\BinaryStringLiteral $x
     * @return void
     */
    public function VisitBinaryStringLiteral($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\BoolLiteral $x
     * @return void
     */
    public function VisitBoolLiteral($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\NullLiteral $x
     * @return void
     */
    public function VisitNullLiteral($x) {}

    /**
     * Visit expressions in echo statement.
     * @param \Devsense\PHP\Syntax\Ast\EchoStmt $x
     * @return void
     */
    public function VisitEchoStmt($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\HaltCompiler $x
     * @return void
     */
    public function VisitHaltCompiler($x) {}

    /**
     * Visit global scope element and all children.
     * @param \Devsense\PHP\Syntax\Ast\GlobalCode $x GlobalCode.
     * @return void
     */
    public function VisitGlobalCode($x) {}

    /**
     * Visit namespace statements.
     * @param \Devsense\PHP\Syntax\Ast\NamespaceDecl $x
     * @return void
     */
    public function VisitNamespaceDecl($x) {}

    /**
     * Visit constant declarations.
     * @param \Devsense\PHP\Syntax\Ast\GlobalConstDeclList $x
     * @return void
     */
    public function VisitGlobalConstDeclList($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\GlobalConstantDecl $x
     * @return void
     */
    public function VisitGlobalConstantDecl($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\IncDecEx $x
     * @return void
     */
    public function VisitIncDecEx($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\AssignEx $x
     * @return void
     */
    public function VisitAssignEx($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\ValueAssignEx $x
     * @return void
     */
    public function VisitValueAssignEx($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\RefAssignEx $x
     * @return void
     */
    public function VisitRefAssignEx($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\UnaryEx $x
     * @return void
     */
    public function VisitUnaryEx($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\BinaryEx $x
     * @return void
     */
    public function VisitBinaryEx($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\DirectFcnCall $x
     * @return void
     */
    public function VisitDirectFcnCall($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\IndirectFcnCall $x
     * @return void
     */
    public function VisitIndirectFcnCall($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\DirectStMtdCall $x
     * @return void
     */
    public function VisitDirectStMtdCall($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\IndirectStMtdCall $x
     * @return void
     */
    public function VisitIndirectStMtdCall($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\ActualParam $x
     * @return void
     */
    public function VisitActualParam($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\BlockStmt $x
     * @return void
     */
    public function VisitBlockStmt($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\TraitAdaptationBlock $x
     * @return void
     */
    public function VisitTraitAdaptationBlock($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\JumpStmt $x
     * @return void
     */
    public function VisitJumpStmt($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\WhileStmt $x
     * @return void
     */
    public function VisitWhileStmt($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\DirectVarUse $x
     * @return void
     */
    public function VisitDirectVarUse($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\IndirectVarUse $x
     * @return void
     */
    public function VisitIndirectVarUse($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\StringLiteralDereferenceEx $x
     * @return void
     */
    public function VisitStringLiteralDereferenceEx($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\DirectStFldUse $x
     * @return void
     */
    public function VisitDirectStFldUse($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\IndirectStFldUse $x
     * @return void
     */
    public function VisitIndirectStFldUse($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\ConcatEx $x
     * @return void
     */
    public function VisitConcatEx($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\ConditionalEx $x
     * @return void
     */
    public function VisitConditionalEx($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\ForStmt $x
     * @return void
     */
    public function VisitForStmt($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\IfStmt $x
     * @return void
     */
    public function VisitIfStmt($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\ConditionalStmt $x
     * @return void
     */
    public function VisitConditionalStmt($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\ForeachStmt $x
     * @return void
     */
    public function VisitForeachStmt($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\SwitchStmt $x
     * @return void
     */
    public function VisitSwitchStmt($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\CaseItem $x
     * @return void
     */
    public function VisitCaseItem($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\DefaultItem $x
     * @return void
     */
    public function VisitDefaultItem($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\ShellEx $x
     * @return void
     */
    public function VisitShellEx($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\TryStmt $x
     * @return void
     */
    public function VisitTryStmt($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\CatchItem $x
     * @return void
     */
    public function VisitCatchItem($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\FinallyItem $x
     * @return void
     */
    public function VisitFinallyItem($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\ClassTypeRef $x
     * @return void
     */
    public function VisitClassTypeRef($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\TranslatedTypeRef $x
     * @return void
     */
    public function VisitTranslatedTypeRef($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\IndirectTypeRef $x
     * @return void
     */
    public function VisitIndirectTypeRef($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\PrimitiveTypeRef $x
     * @return void
     */
    public function VisitPrimitiveTypeRef($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\ReservedTypeRef $x
     * @return void
     */
    public function VisitReservedTypeRef($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\NullableTypeRef $x
     * @return void
     */
    public function VisitNullableTypeRef($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\MultipleTypeRef $x
     * @return void
     */
    public function VisitMultipleTypeRef($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\IntersectionTypeRef $x
     * @return void
     */
    public function VisitIntersectionTypeRef($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\GenericTypeRef $x
     * @return void
     */
    public function VisitGenericTypeRef($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\GotoStmt $x
     * @return void
     */
    public function VisitGotoStmt($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\LabelStmt $x
     * @return void
     */
    public function VisitLabelStmt($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\NewEx $x
     * @return void
     */
    public function VisitNewEx($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\FunctionDecl $x
     * @return void
     */
    public function VisitFunctionDecl($x) {}

    /**
     * Visit  expression.
     * @param \Devsense\PHP\Syntax\Ast\LambdaFunctionExpr $x
     * @return void
     */
    public function VisitLambdaFunctionExpr($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\FormalParam $x
     * @return void
     */
    public function VisitFormalParam($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\YieldEx $x
     * @return void
     */
    public function VisitYieldEx($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\YieldFromEx $x
     * @return void
     */
    public function VisitYieldFromEx($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\DeclareStmt $x
     * @return void
     */
    public function VisitDeclareStmt($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\UseStatement $x
     * @return void
     */
    public function VisitUseStatement($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\NamedTypeDecl $x
     * @return void
     */
    public function VisitNamedTypeDecl($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\AnonymousTypeDecl $x
     * @return void
     */
    public function VisitAnonymousTypeDecl($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\FieldDeclList $x
     * @return void
     */
    public function VisitFieldDeclList($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\FieldDecl $x
     * @param \Devsense\PHP\Syntax\PhpMemberAttributes $attributes
     * @return void
     */
    public function VisitFieldDecl($x, $attributes) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\ConstDeclList $x
     * @return void
     */
    public function VisitConstDeclList($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\ClassConstantDecl $x
     * @param \Devsense\PHP\Syntax\PhpMemberAttributes $attributes
     * @return void
     */
    public function VisitClassConstantDecl($x, $attributes) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\MethodDecl $x
     * @return void
     */
    public function VisitMethodDecl($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\UnsetStmt $x
     * @return void
     */
    public function VisitUnsetStmt($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\TraitsUse $x
     * @return void
     */
    public function VisitTraitsUse($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\TraitsUse\TraitAdaptationPrecedence $x
     * @return void
     */
    public function VisitTraitAdaptationPrecedence($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\TraitsUse\TraitAdaptationAlias $x
     * @return void
     */
    public function VisitTraitAdaptationAlias($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\GlobalStmt $x
     * @return void
     */
    public function VisitGlobalStmt($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\StaticStmt $x
     * @return void
     */
    public function VisitStaticStmt($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\VarLikeConstructUse $x
     * @return void
     */
    public function VisitVarLikeConstructUse($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\GlobalConstUse $x
     * @return void
     */
    public function VisitGlobalConstUse($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\DirectClassConstUse $x
     * @return void
     */
    public function VisitDirectClassConstUse($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\ItemUse $x
     * @return void
     */
    public function VisitItemUse($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\ArrayEx $x
     * @return void
     */
    public function VisitListEx($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\ArrayEx $x
     * @return void
     */
    public function VisitArrayEx($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\EmptyEx $x
     * @return void
     */
    public function VisitEmptyEx($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\ExitEx $x
     * @return void
     */
    public function VisitExitEx($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\EvalEx $x
     * @return void
     */
    public function VisitEvalEx($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\IssetEx $x
     * @return void
     */
    public function VisitIssetEx($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\IncludingEx $x
     * @return void
     */
    public function VisitIncludingEx($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\AssertEx $x
     * @return void
     */
    public function VisitAssertEx($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\InstanceOfEx $x
     * @return void
     */
    public function VisitInstanceOfEx($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\PHPDocStmt $x
     * @return void
     */
    public function VisitPHPDocStmt($x) {}

}
