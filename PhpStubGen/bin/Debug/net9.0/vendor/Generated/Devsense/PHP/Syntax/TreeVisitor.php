<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.TreeVisitor
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Class visits recursively each AstNode
 */
class TreeVisitor
{
    /**
     * Visit language element and all children recursively. Depth-first search.
     * @param \Devsense\PHP\Syntax\Ast\ILangElement $element Any LanguageElement. Can be null.
     * @return void
     */
    public function VisitElement($element) {}

    /**
     * Visit global scope element and all children.
     * @param \Devsense\PHP\Syntax\Ast\GlobalCode $x GlobalCode.
     * @return void
     */
    public function VisitGlobalCode($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\HaltCompiler $x
     * @return void
     */
    public function VisitHaltCompiler($x) {}

    /**
     * Visit statements and catches.
     * @param \Devsense\PHP\Syntax\Ast\TryStmt $x
     * @return void
     */
    public function VisitTryStmt($x) {}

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
     * @param \Devsense\PHP\Syntax\Ast\TraitAdaptationBlock $x
     * @return void
     */
    public function VisitTraitAdaptationBlock($x) {}

    /**
     * Visit statements in given Block Statement.
     * @param \Devsense\PHP\Syntax\Ast\BlockStmt $x Block statement.
     * @return void
     */
    public function VisitBlockStmt($x) {}

    /**
     * Visit expression in given expression statement.
     * @param \Devsense\PHP\Syntax\Ast\ExpressionStmt $x
     * @return void
     */
    public function VisitExpressionStmt($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\EmptyStmt $x
     * @return void
     */
    public function VisitEmptyStmt($x) {}

    /**
     * Visit each VariableUse in unset variable list.
     * @param \Devsense\PHP\Syntax\Ast\UnsetStmt $x
     * @return void
     */
    public function VisitUnsetStmt($x) {}

    /**
     * Visit each SimpleVarUse in global variable list.
     * @param \Devsense\PHP\Syntax\Ast\GlobalStmt $x
     * @return void
     */
    public function VisitGlobalStmt($x) {}

    /**
     * Visit each StaticVarDecl in static variable list.
     * @param \Devsense\PHP\Syntax\Ast\StaticStmt $x
     * @return void
     */
    public function VisitStaticStmt($x) {}

    /**
     * Visits declare statement and its inner statement.
     * @param \Devsense\PHP\Syntax\Ast\DeclareStmt $x
     * @return void
     */
    public function VisitDeclareStmt($x) {}

    /**
     * Visits single FQN use within .
     * @param \Devsense\PHP\Syntax\Ast\UseBase $x
     * @return void
     */
    public function VisitUse($x) {}

    /**
     * Visits use statement and its inner statement.
     * @param \Devsense\PHP\Syntax\Ast\UseStatement $x
     * @return void
     */
    public function VisitUseStatement($x) {}

    /**
     * Visists a statement representing a PHPDoc
     * @param \Devsense\PHP\Syntax\Ast\PHPDocStmt $x
     * @return void
     */
    public function VisitPHPDocStmt($x) {}

    /**
     * Visit all conditional statements. See VisitConditionalStmt(ConditionalStmt x).
     * @param \Devsense\PHP\Syntax\Ast\IfStmt $x
     * @return void
     */
    public function VisitIfStmt($x) {}

    /**
     * Visits condition and statement.
     * @param \Devsense\PHP\Syntax\Ast\ConditionalStmt $x
     * @return void
     */
    public function VisitConditionalStmt($x) {}

    /**
     * Visit type members.
     * @param \Devsense\PHP\Syntax\Ast\TypeDecl $x
     * @return void
     */
    public function VisitTypeDecl($x) {}

    /**
     * Visit named type.
     * @param \Devsense\PHP\Syntax\Ast\NamedTypeDecl $x
     * @return void
     */
    public function VisitNamedTypeDecl($x) {}

    /**
     * Visit anonymous type.
     * @param \Devsense\PHP\Syntax\Ast\AnonymousTypeDecl $x
     * @return void
     */
    public function VisitAnonymousTypeDecl($x) {}

    /**
     * Visit method parameters and method body.
     * @param \Devsense\PHP\Syntax\Ast\MethodDecl $x
     * @return void
     */
    public function VisitMethodDecl($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\PropertyDecl $x
     * @return void
     */
    public function VisitPropertyDecl($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\PropertyHookDecl $x
     * @return void
     */
    public function VisitPropertyHookDecl($x) {}

    /**
     * Visit each FieldDecl in the given FieldDeclList.
     * @param \Devsense\PHP\Syntax\Ast\FieldDeclList $x
     * @return void
     */
    public function VisitFieldDeclList($x) {}

    /**
     * Visit FieldDecl initializer expression.
     * @param \Devsense\PHP\Syntax\Ast\FieldDecl $x
     * @return void
     */
    public function VisitFieldDecl($x) {}

    /**
     * Visit each ClassConstantDecl in ConstDeclList.
     * @param \Devsense\PHP\Syntax\Ast\ConstDeclList $x
     * @return void
     */
    public function VisitConstDeclList($x) {}

    /**
     * Visit given constant and constant initializer expression.
     * @param \Devsense\PHP\Syntax\Ast\ClassConstantDecl $x
     * @return void
     */
    public function VisitClassConstantDecl($x) {}

    /**
     * Visit constant initializer expression.
     * @param \Devsense\PHP\Syntax\Ast\ConstantDecl $x
     * @return void
     */
    public function VisitConstantDecl($x) {}

    /**
     * Visit enum case declaration.
     * @param \Devsense\PHP\Syntax\Ast\EnumCaseDecl $x
     * @return void
     */
    public function VisitEnumCaseDecl($x) {}

    /**
     * Visit function parameters and function body.
     * @param \Devsense\PHP\Syntax\Ast\FunctionDecl $x
     * @return void
     */
    public function VisitFunctionDecl($x) {}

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
     * Visit expressions in echo statement.
     * @param \Devsense\PHP\Syntax\Ast\EchoStmt $x
     * @return void
     */
    public function VisitEchoStmt($x) {}

    /**
     * Visit switch value and switch items.
     * @param \Devsense\PHP\Syntax\Ast\SwitchStmt $x
     * @return void
     */
    public function VisitSwitchStmt($x) {}

    /**
     * Visit switch-case item. Case expression and case body.
     * @param \Devsense\PHP\Syntax\Ast\CaseItem $x
     * @return void
     */
    public function VisitCaseItem($x) {}

    /**
     * Visit switch-default item. Visit case body.
     * @param \Devsense\PHP\Syntax\Ast\DefaultItem $x
     * @return void
     */
    public function VisitDefaultItem($x) {}

    /**
     * Called by derived objects visitor (CaseItem and DefaultItem). Visit all statements in SwitchItem.
     * @param \Devsense\PHP\Syntax\Ast\SwitchItem $x SwitchItem, CaseItem or DefaultItem.
     * @return void
     */
    public function VisitSwitchItem($x) {}

    /**
     * Visit match expression.
     * @param \Devsense\PHP\Syntax\Ast\MatchEx $x
     * @return void
     */
    public function VisitMatchEx($x) {}

    /**
     * Visit match arm.
     * @param \Devsense\PHP\Syntax\Ast\MatchArm $x
     * @return void
     */
    public function VisitMatchItem($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\JumpStmt $x
     * @return void
     */
    public function VisitJumpStmt($x) {}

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
     * Visit cycle condition expression and cycle body.
     * @param \Devsense\PHP\Syntax\Ast\WhileStmt $x
     * @return void
     */
    public function VisitWhileStmt($x) {}

    /**
     * Visit "for" initialization,condition and action expressions. Visit "for" body.
     * @param \Devsense\PHP\Syntax\Ast\ForStmt $x
     * @return void
     */
    public function VisitForStmt($x) {}

    /**
     * Visit enumeree and body.
     * @param \Devsense\PHP\Syntax\Ast\ForeachStmt $x
     * @return void
     */
    public function VisitForeachStmt($x) {}

    /**
     * Visit foreach variable used for value and key.
     * @param \Devsense\PHP\Syntax\Ast\ForeachVar $x
     * @return void
     */
    public function VisitForeachVar($x) {}

    /**
     * Visit  and its contained expression.
     * @param \Devsense\PHP\Syntax\Ast\EncapsedExpression $x
     * @return void
     */
    public function VisitEncapsedExpression($x) {}

    /**
     * Called when derived class visited.
     * @param \Devsense\PHP\Syntax\Ast\ConstantUse $x
     * @return void
     */
    public function VisitConstantUse($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\DirectVarUse $x
     * @return void
     */
    public function VisitDirectVarUse($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\GlobalConstUse $x
     * @return void
     */
    public function VisitGlobalConstUse($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\ClassConstUse $x
     * @return void
     */
    public function VisitClassConstUse($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\DirectClassConstUse $x
     * @return void
     */
    public function VisitDirectClassConstUse($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\IndirectClassConstUse $x
     * @return void
     */
    public function VisitIndirectClassConstUse($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\PseudoClassConstUse $x
     * @return void
     */
    public function VisitPseudoClassConstUse($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\PseudoConstUse $x
     * @return void
     */
    public function VisitPseudoConstUse($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\IndirectVarUse $x
     * @return void
     */
    public function VisitIndirectVarUse($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\VarLikeConstructUse $x
     * @return void
     */
    public function VisitVarLikeConstructUse($x) {}

    /**
     * Visit include target.
     * @param \Devsense\PHP\Syntax\Ast\IncludingEx $x
     * @return void
     */
    public function VisitIncludingEx($x) {}

    /**
     * Visit each VariableUse in isset variable list.
     * @param \Devsense\PHP\Syntax\Ast\IssetEx $x
     * @return void
     */
    public function VisitIssetEx($x) {}

    /**
     * Visit parameter of "empty".
     * @param \Devsense\PHP\Syntax\Ast\EmptyEx $x
     * @return void
     */
    public function VisitEmptyEx($x) {}

    /**
     * Visit parameter of "eval".
     * @param \Devsense\PHP\Syntax\Ast\EvalEx $x
     * @return void
     */
    public function VisitEvalEx($x) {}

    /**
     * Visit exit expression.
     * @param \Devsense\PHP\Syntax\Ast\ExitEx $x
     * @return void
     */
    public function VisitExitEx($x) {}

    /**
     * Visit left and right expressions of binary expression.
     * @param \Devsense\PHP\Syntax\Ast\BinaryEx $x
     * @return void
     */
    public function VisitBinaryEx($x) {}

    /**
     * Visit shell command expression.
     * @param \Devsense\PHP\Syntax\Ast\ShellEx $x
     * @return void
     */
    public function VisitShellEx($x) {}

    /**
     * Visit item use index (if not null) and array.
     * @param \Devsense\PHP\Syntax\Ast\ItemUse $x
     * @return void
     */
    public function VisitItemUse($x) {}

    /**
     * Visits string literal dereferencing.
     * @param \Devsense\PHP\Syntax\Ast\StringLiteralDereferenceEx $x
     * @return void
     */
    public function VisitStringLiteralDereferenceEx($x) {}

    /**
     * Called when derived class visited.
     * @param \Devsense\PHP\Syntax\Ast\FunctionCall $x
     * @return void
     */
    public function VisitFunctionCall($x) {}

    /**
     * Visit function call actual parameters.
     * @param \Devsense\PHP\Syntax\Ast\DirectFcnCall $x
     * @return void
     */
    public function VisitDirectFcnCall($x) {}

    /**
     * Visit name expression and actual parameters.
     * @param \Devsense\PHP\Syntax\Ast\IndirectFcnCall $x
     * @return void
     */
    public function VisitIndirectFcnCall($x) {}

    /**
     * Visit function call actual parameters.
     * @param \Devsense\PHP\Syntax\Ast\DirectStMtdCall $x
     * @return void
     */
    public function VisitDirectStMtdCall($x) {}

    /**
     * Visit name expression and method call actual parameters.
     * @param \Devsense\PHP\Syntax\Ast\IndirectStMtdCall $x
     * @return void
     */
    public function VisitIndirectStMtdCall($x) {}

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
     * Visit new array items initializers.
     * @param \Devsense\PHP\Syntax\Ast\ArrayEx $x
     * @return void
     */
    public function VisitArrayEx($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\ArrayItem $item
     * @return void
     */
    public function VisitArrayItem($item) {}

    /**
     * Visit conditions.
     * @param \Devsense\PHP\Syntax\Ast\ConditionalEx $x
     * @return void
     */
    public function VisitConditionalEx($x) {}

    /**
     * Visit variable that is incremented (or decremented).
     * @param \Devsense\PHP\Syntax\Ast\IncDecEx $x
     * @return void
     */
    public function VisitIncDecEx($x) {}

    /**
     * Visit l-value of assignment.
     * @param \Devsense\PHP\Syntax\Ast\AssignEx $x
     * @return void
     */
    public function VisitAssignEx($x) {}

    /**
     * Visit left and right values in assignment.
     * @param \Devsense\PHP\Syntax\Ast\ValueAssignEx $x
     * @return void
     */
    public function VisitValueAssignEx($x) {}

    /**
     * Visit left and right values in ref assignment.
     * @param \Devsense\PHP\Syntax\Ast\RefAssignEx $x
     * @return void
     */
    public function VisitRefAssignEx($x) {}

    /**
     * Visit unary expression.
     * @param \Devsense\PHP\Syntax\Ast\UnaryEx $x
     * @return void
     */
    public function VisitUnaryEx($x) {}

    /**
     * Visit "new" call parameters.
     * @param \Devsense\PHP\Syntax\Ast\NewEx $x
     * @return void
     */
    public function VisitNewEx($x) {}

    /**
     * Visit instanceof expression.
     * @param \Devsense\PHP\Syntax\Ast\InstanceOfEx $x
     * @return void
     */
    public function VisitInstanceOfEx($x) {}

    /**
     * Visit typeof ClassNameRef expression.
     * @param \Devsense\PHP\Syntax\Ast\TypeOfEx $x
     * @return void
     */
    public function VisitTypeOfEx($x) {}

    /**
     * Visit expressions in PHP concat.
     * @param \Devsense\PHP\Syntax\Ast\ConcatEx $x
     * @return void
     */
    public function VisitConcatEx($x) {}

    /**
     * Visit list initializer expressions and r-value (if not null)
     * @param \Devsense\PHP\Syntax\Ast\ArrayEx $x
     * @return void
     */
    public function VisitListEx($x) {}

    /**
     * Visit  expression.
     * @param \Devsense\PHP\Syntax\Ast\LambdaFunctionExpr $x
     * @return void
     */
    public function VisitLambdaFunctionExpr($x) {}

    /**
     * Visit  expression.
     * @param \Devsense\PHP\Syntax\Ast\YieldEx $x
     * @return void
     */
    public function VisitYieldEx($x) {}

    /**
     * Visit  expression.
     * @param \Devsense\PHP\Syntax\Ast\YieldFromEx $x
     * @return void
     */
    public function VisitYieldFromEx($x) {}

    /**
     * Visit throw expression.
     * @param \Devsense\PHP\Syntax\Ast\ThrowEx $x
     * @return void
     */
    public function VisitThrowEx($x) {}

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
     * Visit catch. Variable first then body statements.
     * @param \Devsense\PHP\Syntax\Ast\CatchItem $x
     * @return void
     */
    public function VisitCatchItem($x) {}

    /**
     * Visit .
     * @param \Devsense\PHP\Syntax\Ast\FinallyItem $x
     * @return void
     */
    public function VisitFinallyItem($x) {}

    /**
     * Visit static variable declaration, variable name and initializer expression.
     * @param \Devsense\PHP\Syntax\Ast\StaticVarDecl $x
     * @return void
     */
    public function VisitStaticVarDecl($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\FormalTypeParam $x
     * @return void
     */
    public function VisitFormalTypeParam($x) {}

    /**
     * Visit formal parameter initializer expression.
     * @param \Devsense\PHP\Syntax\Ast\FormalParam $x
     * @return void
     */
    public function VisitFormalParam($x) {}

    /**
     * Visit actual parameter expression.
     * @param \Devsense\PHP\Syntax\Ast\ActualParam $x
     * @return void
     */
    public function VisitActualParam($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\PrimitiveTypeRef $x
     * @return void
     */
    public function VisitPrimitiveTypeRef($x) {}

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
     * @param \Devsense\PHP\Syntax\Ast\ReservedTypeRef $x
     * @return void
     */
    public function VisitReservedTypeRef($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\IndirectTypeRef $x
     * @return void
     */
    public function VisitIndirectTypeRef($x) {}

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
     * @param \Devsense\PHP\Syntax\Ast\AnonymousTypeRef $x
     * @return void
     */
    public function VisitAnonymousTypeRef($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\AssertEx $x
     * @return void
     */
    public function VisitAssertEx($x) {}

    /**
     * @param \Devsense\PHP\Ast\DocBlock\IDocBlock $x
     * @return void
     */
    public function VisitPHPDocBlock($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\AttributeElement $x
     * @return void
     */
    public function VisitAttribute($x) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\AttributeGroup $x
     * @return void
     */
    public function VisitAttributeGroup($x) {}

}
