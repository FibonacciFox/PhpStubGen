<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.BasicNodesFactory
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Nodes factory used by .
 */
class BasicNodesFactory
{
    /**
     * @var \Devsense\PHP\Syntax\SourceUnit
     * Gets associated source unit.
     */
    public $SourceUnit;

    /**
     * @method \Devsense\PHP\Syntax\Ast\LangElement Call(\Devsense\PHP\Text\Span $span, \Devsense\PHP\Syntax\Ast\LangElement $nameExpr, \Devsense\PHP\Syntax\Ast\CallSignature $signature, \Devsense\PHP\Syntax\Ast\LangElement $memberOfOpt)
     * @method \Devsense\PHP\Syntax\Ast\LangElement Call(\Devsense\PHP\Text\Span $span, \Devsense\PHP\Syntax\Name $name, \Devsense\PHP\Text\Span $nameSpan, \Devsense\PHP\Syntax\Ast\CallSignature $signature, \Devsense\PHP\Syntax\Ast\TypeRef $typeRef)
     * @method \Devsense\PHP\Syntax\Ast\LangElement Call(\Devsense\PHP\Text\Span $span, \Devsense\PHP\Syntax\TranslatedQualifiedName $name, \Devsense\PHP\Syntax\Ast\CallSignature $signature, \Devsense\PHP\Syntax\Ast\LangElement $memberOfOpt)
     * @method \Devsense\PHP\Syntax\Ast\LangElement Variable(\Devsense\PHP\Text\Span $span, \Devsense\PHP\Syntax\Ast\LangElement $nameExpr, \Devsense\PHP\Syntax\Ast\LangElement $memberOfOpt)
     * @method \Devsense\PHP\Syntax\Ast\LangElement Variable(\Devsense\PHP\Text\Span $span, string $name, \Devsense\PHP\Syntax\Ast\TypeRef $typeRef)
     * @method \Devsense\PHP\Syntax\Ast\LangElement Variable(\Devsense\PHP\Text\Span $span, string $name, \Devsense\PHP\Syntax\Ast\LangElement $memberOfOpt, bool $hasDollar)
     * @method \Devsense\PHP\Syntax\Ast\TypeRef TypeReference(\Devsense\PHP\Text\Span $span, \Devsense\PHP\Syntax\Ast\LangElement $varName)
     * @method \Devsense\PHP\Syntax\Ast\LangElement ClassConstUse(\Devsense\PHP\Text\Span $span, \Devsense\PHP\Syntax\Ast\TypeRef $tref, \Devsense\PHP\Syntax\Name $name, \Devsense\PHP\Text\Span $nameSpan)
     */
    /**
     * @param \Devsense\PHP\Text\Span $span
     * @param bool $braces
     * @param \Devsense\PHP\Syntax\Ast\LangElement $expression
     * @param \Devsense\PHP\Syntax\Ast\LangElement $indexOpt
     * @return \Devsense\PHP\Syntax\Ast\LangElement
     */
    public function ArrayItem($span, $braces, $expression, $indexOpt) {}

    /**
     * @param \Devsense\PHP\Text\Span $span
     * @param \Devsense\PHP\Syntax\Ast\LangElement $indexOpt
     * @param \Devsense\PHP\Syntax\Ast\LangElement $valueExpr
     * @return \Devsense\PHP\Syntax\Ast\ArrayItem
     */
    public function ArrayItemValue($span, $indexOpt, $valueExpr) {}

    /**
     * @param \Devsense\PHP\Text\Span $span
     * @param \Devsense\PHP\Syntax\Ast\LangElement $indexOpt
     * @param \Devsense\PHP\Syntax\Ast\LangElement $variable
     * @return \Devsense\PHP\Syntax\Ast\ArrayItem
     */
    public function ArrayItemRef($span, $indexOpt, $variable) {}

    /**
     * @param \Devsense\PHP\Text\Span $span
     * @param \Devsense\PHP\Syntax\Ast\LangElement $expression
     * @return \Devsense\PHP\Syntax\Ast\ArrayItem
     */
    public function ArrayItemSpread($span, $expression) {}

    /**
     * @param \Devsense\PHP\Text\Span $span
     * @param \Devsense\PHP\Syntax\Ast\LangElement $target
     * @param \Devsense\PHP\Syntax\Ast\LangElement $value
     * @param \Devsense\PHP\Syntax\Ast\Operations $assignOp
     * @return \Devsense\PHP\Syntax\Ast\LangElement
     */
    public function Assignment($span, $target, $value, $assignOp) {}

    /**
     * @param \Devsense\PHP\Text\Span $span
     * @param \Devsense\PHP\Syntax\Ast\Operations $operation
     * @param \Devsense\PHP\Syntax\Ast\LangElement $leftExpression
     * @param \Devsense\PHP\Syntax\Ast\LangElement $rightExpression
     * @return \Devsense\PHP\Syntax\Ast\LangElement
     */
    public function BinaryOperation($span, $operation, $leftExpression, $rightExpression) {}

    /**
     * @param \Devsense\PHP\Text\Span $span
     * @param string $content
     * @return \Devsense\PHP\Syntax\Ast\LangElement
     */
    public function BlockComment($span, $content) {}

    /**
     * @param \Devsense\PHP\Text\Span $span
     * @param \Devsense\PHP\Syntax\Ast\LangElement $nameExpr
     * @param \Devsense\PHP\Syntax\Ast\CallSignature $signature
     * @param \Devsense\PHP\Syntax\Ast\TypeRef $typeRef
     * @return \Devsense\PHP\Syntax\Ast\LangElement
     */
    public function Call($span, $nameExpr, $signature, $typeRef) {}

    /**
     * @param \Devsense\PHP\Text\Span $span
     * @param \Devsense\PHP\Syntax\VariableName $name
     * @param \Devsense\PHP\Text\Span $nameSpan
     * @param \Devsense\PHP\Syntax\Ast\LangElement $initializer
     * @return \Devsense\PHP\Syntax\Ast\LangElement
     */
    public function ClassConstDecl($span, $name, $nameSpan, $initializer) {}

    /**
     * @param \Devsense\PHP\Text\Span $span
     * @param string $name
     * @param \Devsense\PHP\Text\Span $nameSpan
     * @param \Devsense\PHP\Syntax\Ast\LangElement $expression
     * @return \Devsense\PHP\Syntax\Ast\LangElement
     */
    public function EnumCase($span, $name, $nameSpan, $expression) {}

    /**
     * @param \Devsense\PHP\Text\Span $span
     * @param \Devsense\PHP\Syntax\Ast\LangElement $body
     * @param \Devsense\PHP\Syntax\Ast\LangElement $cond
     * @param \Devsense\PHP\Text\Span $parenthesesSpan
     * @param \Devsense\PHP\Text\Span $whileSpan
     * @return \Devsense\PHP\Syntax\Ast\LangElement
     */
    public function Do($span, $body, $cond, $parenthesesSpan, $whileSpan) {}

    /**
     * @param \Devsense\PHP\Text\Span $span
     * @param \Devsense\PHP\Syntax\Ast\LangElement $code
     * @return \Devsense\PHP\Syntax\Ast\LangElement
     */
    public function Eval($span, $code) {}

    /**
     * @param \Devsense\PHP\Text\Span $span
     * @param \Devsense\PHP\Syntax\Ast\LangElement $expression
     * @param \Devsense\PHP\Syntax\Tokens $openDelimiter
     * @return \Devsense\PHP\Syntax\Ast\LangElement
     */
    public function EncapsedExpression($span, $expression, $openDelimiter) {}

    /**
     * @param \Devsense\PHP\Text\Span $span
     * @param \Devsense\PHP\Syntax\Ast\LangElement $expression
     * @param \Devsense\PHP\Syntax\Tokens $openDelimiter
     * @return \Devsense\PHP\Syntax\Ast\LangElement
     */
    public function StringEncapsedExpression($span, $expression, $openDelimiter) {}

    /**
     * @param \Devsense\PHP\Text\Span $span
     * @param \Devsense\PHP\Syntax\Ast\LangElement $expression
     * @param \Devsense\PHP\Syntax\Tokens $quoteStyle
     * @param \Devsense\PHP\Syntax\Lexer\HereDocTokenValue $heredoc
     * @return \Devsense\PHP\Syntax\Ast\LangElement
     */
    public function HeredocExpression($span, $expression, $quoteStyle, $heredoc) {}

    /**
     * @param \Devsense\PHP\Text\Span $span
     * @param \Devsense\PHP\Syntax\Ast\LangElement $statusOpt
     * @return \Devsense\PHP\Syntax\Ast\LangElement
     */
    public function Exit($span, $statusOpt) {}

    /**
     * @param \Devsense\PHP\Text\Span $span
     * @param \Devsense\PHP\Syntax\Ast\LangElement $code
     * @return \Devsense\PHP\Syntax\Ast\LangElement
     */
    public function Empty($span, $code) {}

    /**
     * An empty statement (;).
     * @param \Devsense\PHP\Text\Span $span Semicolon position.
     * @return \Devsense\PHP\Syntax\Ast\LangElement Empty statement.
     */
    public function EmptyStmt($span) {}

    /**
     * @param \Devsense\PHP\Text\Span $span
     * @param \Devsense\PHP\Syntax\VariableName $name
     * @param \Devsense\PHP\Syntax\Ast\LangElement $initializerOpt
     * @return \Devsense\PHP\Syntax\Ast\LangElement
     */
    public function FieldDecl($span, $name, $initializerOpt) {}

    /**
     * @param \Devsense\PHP\Text\Span $span
     * @param \Devsense\PHP\Syntax\Ast\LangElement $enumeree
     * @param \Devsense\PHP\Syntax\Ast\ForeachVar $keyOpt
     * @param \Devsense\PHP\Syntax\Ast\ForeachVar $value
     * @param \Devsense\PHP\Syntax\Ast\LangElement $body
     * @return \Devsense\PHP\Syntax\Ast\LangElement
     */
    public function Foreach($span, $enumeree, $keyOpt, $value, $body) {}

    /**
     * @param \Devsense\PHP\Text\Span $span
     * @param bool $conditional
     * @param bool $aliasReturn
     * @param \Devsense\PHP\Syntax\PhpMemberAttributes $attributes
     * @param \Devsense\PHP\Syntax\Ast\TypeRef $returnType
     * @param \Devsense\PHP\Syntax\Name $name
     * @param \Devsense\PHP\Text\Span $nameSpan
     * @param array $typeParamsOpt
     * @param array $formalParams
     * @param \Devsense\PHP\Text\Span $formalParamsSpan
     * @param \Devsense\PHP\Syntax\Ast\LangElement $body
     * @return \Devsense\PHP\Syntax\Ast\LangElement
     */
    public function Function($span, $conditional, $aliasReturn, $attributes, $returnType, $name, $nameSpan, $typeParamsOpt, $formalParams, $formalParamsSpan, $body) {}

    /**
     * @param \Devsense\PHP\Text\Span $span
     * @param \Devsense\PHP\Text\Span $headingSpan
     * @param bool $aliasReturn
     * @param \Devsense\PHP\Syntax\Ast\TypeRef $returnType
     * @param array $formalParams
     * @param \Devsense\PHP\Text\Span $formalParamsSpan
     * @param array $lexicalVars
     * @param \Devsense\PHP\Syntax\Ast\LangElement $body
     * @return \Devsense\PHP\Syntax\Ast\LangElement
     */
    public function Lambda($span, $headingSpan, $aliasReturn, $returnType, $formalParams, $formalParamsSpan, $lexicalVars, $body) {}

    /**
     * @param \Devsense\PHP\Text\Span $span
     * @param \Devsense\PHP\Text\Span $headingSpan
     * @param bool $aliasReturn
     * @param \Devsense\PHP\Syntax\Ast\TypeRef $returnType
     * @param array $formalParams
     * @param \Devsense\PHP\Text\Span $formalParamsSpan
     * @param \Devsense\PHP\Syntax\Ast\LangElement $expression
     * @return \Devsense\PHP\Syntax\Ast\LangElement
     */
    public function ArrowFunc($span, $headingSpan, $aliasReturn, $returnType, $formalParams, $formalParamsSpan, $expression) {}

    /**
     * @param \Devsense\PHP\Text\Span $span
     * @param bool $aliasReturn
     * @param \Devsense\PHP\Syntax\PhpMemberAttributes $attributes
     * @param \Devsense\PHP\Syntax\Name $name
     * @param \Devsense\PHP\Text\Span $nameSpan
     * @param array $formalParams
     * @param \Devsense\PHP\Text\Span $formalParamsSpan
     * @param \Devsense\PHP\Syntax\Ast\LangElement $body
     * @return \Devsense\PHP\Syntax\Ast\LangElement
     */
    public function PropertyHook($span, $aliasReturn, $attributes, $name, $nameSpan, $formalParams, $formalParamsSpan, $body) {}

    /**
     * @param \Devsense\PHP\Text\Span $span
     * @param array $statements
     * @param \Devsense\PHP\Syntax\NamingContext $context
     * @return \Devsense\PHP\Syntax\Ast\LangElement
     */
    public function GlobalCode($span, $statements, $context) {}

    /**
     * @param \Devsense\PHP\Text\Span $span
     * @param bool $conditional
     * @param \Devsense\PHP\Syntax\VariableName $name
     * @param \Devsense\PHP\Text\Span $nameSpan
     * @param \Devsense\PHP\Syntax\Ast\LangElement $initializer
     * @return \Devsense\PHP\Syntax\Ast\LangElement
     */
    public function GlobalConstDecl($span, $conditional, $name, $nameSpan, $initializer) {}

    /**
     * @param \Devsense\PHP\Text\Span $span
     * @param string $label
     * @param \Devsense\PHP\Text\Span $labelSpan
     * @return \Devsense\PHP\Syntax\Ast\LangElement
     */
    public function Goto($span, $label, $labelSpan) {}

    /**
     * @param \Devsense\PHP\Text\Span $span
     * @return \Devsense\PHP\Syntax\Ast\LangElement
     */
    public function HaltCompiler($span) {}

    /**
     * @param \Devsense\PHP\Text\Span $span
     * @param \Devsense\PHP\Syntax\Ast\LangElement $cond
     * @param \Devsense\PHP\Text\Span $parenthesesSpan
     * @param \Devsense\PHP\Syntax\Ast\LangElement $body
     * @param \Devsense\PHP\Syntax\Ast\LangElement $elseOpt
     * @return \Devsense\PHP\Syntax\Ast\LangElement
     */
    public function If($span, $cond, $parenthesesSpan, $body, $elseOpt) {}

    /**
     * @param \Devsense\PHP\Text\Span $span
     * @param bool $conditional
     * @param \Devsense\PHP\Syntax\InclusionTypes $type
     * @param \Devsense\PHP\Syntax\Ast\LangElement $fileNameExpression
     * @return \Devsense\PHP\Syntax\Ast\LangElement
     */
    public function Inclusion($span, $conditional, $type, $fileNameExpression) {}

    /**
     * @param \Devsense\PHP\Text\Span $span
     * @param \Devsense\PHP\Syntax\Ast\LangElement $refexpression
     * @param bool $inc
     * @param bool $post
     * @return \Devsense\PHP\Syntax\Ast\LangElement
     */
    public function IncrementDecrement($span, $refexpression, $inc, $post) {}

    /**
     * @param \Devsense\PHP\Text\Span $span
     * @param string $html
     * @return \Devsense\PHP\Syntax\Ast\LangElement
     */
    public function InlineHtml($span, $html) {}

    /**
     * @param \Devsense\PHP\Text\Span $span
     * @param \Devsense\PHP\Syntax\Ast\LangElement $expression
     * @param \Devsense\PHP\Syntax\Ast\TypeRef $typeRef
     * @return \Devsense\PHP\Syntax\Ast\LangElement
     */
    public function InstanceOf($span, $expression, $typeRef) {}

    /**
     * @param \Devsense\PHP\Text\Span $span
     * @param \Devsense\PHP\Syntax\Ast\JumpStmt\Types $type
     * @param \Devsense\PHP\Syntax\Ast\LangElement $exprOpt
     * @return \Devsense\PHP\Syntax\Ast\LangElement
     */
    public function Jump($span, $type, $exprOpt) {}

    /**
     * @param \Devsense\PHP\Text\Span $span
     * @param string $label
     * @param \Devsense\PHP\Text\Span $labelSpan
     * @return \Devsense\PHP\Syntax\Ast\LangElement
     */
    public function Label($span, $label, $labelSpan) {}

    /**
     * @param \Devsense\PHP\Text\Span $span
     * @param string $content
     * @return \Devsense\PHP\Syntax\Ast\LangElement
     */
    public function LineComment($span, $content) {}

    /**
     * @param \Devsense\PHP\Text\Span $span
     * @param array $items
     * @param bool $isOldNotation
     * @return \Devsense\PHP\Syntax\Ast\LangElement
     */
    public function List($span, $items, $isOldNotation) {}

    /**
     * @param \Devsense\PHP\Text\Span $span
     * @param array $uses
     * @param \Devsense\PHP\Syntax\AliasKind $kind
     * @return \Devsense\PHP\Syntax\Ast\LangElement
     */
    public function Use($span, $uses, $kind) {}

    /**
     * @param \Devsense\PHP\Text\Span $span
     * @param \Devsense\PHP\Syntax\Ast\TypeRef $classNameRef
     * @param array $argsOpt
     * @param \Devsense\PHP\Text\Span $argsPosition
     * @return \Devsense\PHP\Syntax\Ast\LangElement
     */
    public function New($span, $classNameRef, $argsOpt, $argsPosition) {}

    /**
     * @param \Devsense\PHP\Text\Span $span
     * @param string $source
     * @return \Devsense\PHP\Ast\DocBlock\IDocBlock
     */
    public function CreateDocBlock($span, $source) {}

    /**
     * @param \Devsense\PHP\Text\Span $span
     * @param \Devsense\PHP\Ast\DocBlock\IDocBlock $block
     * @return \Devsense\PHP\Syntax\Ast\LangElement
     */
    public function PHPDoc($span, $block) {}

    /**
     * @param \Devsense\PHP\Text\Span $span
     * @param \Devsense\PHP\Syntax\Ast\LangElement $command
     * @return \Devsense\PHP\Syntax\Ast\LangElement
     */
    public function Shell($span, $command) {}

    /**
     * @param \Devsense\PHP\Text\Span $span
     * @param \Devsense\PHP\Syntax\Ast\LangElement $valueOpt
     * @param \Devsense\PHP\Syntax\Ast\LangElement $block
     * @return \Devsense\PHP\Syntax\Ast\LangElement
     */
    public function Case($span, $valueOpt, $block) {}

    /**
     * @param \Devsense\PHP\Text\Span $span
     * @param \Devsense\PHP\Syntax\Ast\TypeRef $typeOpt
     * @param \Devsense\PHP\Syntax\Ast\DirectVarUse $variable
     * @param \Devsense\PHP\Syntax\Ast\LangElement $block
     * @return \Devsense\PHP\Syntax\Ast\LangElement
     */
    public function Catch($span, $typeOpt, $variable, $block) {}

    /**
     * @param \Devsense\PHP\Text\Span $span
     * @param \Devsense\PHP\Syntax\Ast\LangElement $block
     * @return \Devsense\PHP\Syntax\Ast\LangElement
     */
    public function Finally($span, $block) {}

    /**
     * @param \Devsense\PHP\Text\Span $span
     * @param \Devsense\PHP\Syntax\Ast\LangElement $expression
     * @return \Devsense\PHP\Syntax\Ast\LangElement
     */
    public function Throw($span, $expression) {}

    /**
     * @param \Devsense\PHP\Text\Span $span
     * @param bool $aliasReturn
     * @param \Devsense\PHP\Syntax\PhpMemberAttributes $attributes
     * @param \Devsense\PHP\Syntax\Ast\TypeRef $returnType
     * @param \Devsense\PHP\Text\Span $returnTypeSpan
     * @param string $name
     * @param \Devsense\PHP\Text\Span $nameSpan
     * @param array $typeParamsOpt
     * @param array $formalParams
     * @param \Devsense\PHP\Text\Span $formalParamsSpan
     * @param array $baseCtorParams
     * @param \Devsense\PHP\Syntax\Ast\LangElement $body
     * @return \Devsense\PHP\Syntax\Ast\LangElement
     */
    public function Method($span, $aliasReturn, $attributes, $returnType, $returnTypeSpan, $name, $nameSpan, $typeParamsOpt, $formalParams, $formalParamsSpan, $baseCtorParams, $body) {}

    /**
     * @param \Devsense\PHP\Text\Span $span
     * @param \Devsense\PHP\Syntax\Ast\Operations $operation
     * @param \Devsense\PHP\Syntax\Ast\LangElement $expression
     * @return \Devsense\PHP\Syntax\Ast\LangElement
     */
    public function UnaryOperation($span, $operation, $expression) {}

    /**
     * @param \Devsense\PHP\Text\Span $span
     * @param \Devsense\PHP\Syntax\Ast\LangElement $nameExpr
     * @param \Devsense\PHP\Syntax\Ast\TypeRef $typeRef
     * @return \Devsense\PHP\Syntax\Ast\LangElement
     */
    public function Variable($span, $nameExpr, $typeRef) {}

    /**
     * @param \Devsense\PHP\Text\Span $span
     * @param \Devsense\PHP\Syntax\Ast\LangElement $variable
     * @param bool $alias
     * @return \Devsense\PHP\Syntax\Ast\ForeachVar
     */
    public function ForeachVariable($span, $variable, $alias) {}

    /**
     * @param \Devsense\PHP\Text\Span $span
     * @param \Devsense\PHP\Syntax\QualifiedName $className
     * @return \Devsense\PHP\Syntax\Ast\TypeRef
     */
    public function TypeReference($span, $className) {}

    /**
     * @param \Devsense\PHP\Text\Span $span
     * @param \Devsense\PHP\Syntax\QualifiedName $className
     * @param \Devsense\PHP\Syntax\Ast\TypeRef $originalType
     * @return \Devsense\PHP\Syntax\Ast\TypeRef
     */
    public function AliasedTypeReference($span, $className, $originalType) {}

    /**
     * @param \Devsense\PHP\Text\Span $span
     * @param \Devsense\PHP\Syntax\Ast\PrimitiveTypeRef\PrimitiveType $tname
     * @return \Devsense\PHP\Syntax\Ast\TypeRef
     */
    public function PrimitiveTypeReference($span, $tname) {}

    /**
     * @param \Devsense\PHP\Text\Span $span
     * @param \Devsense\PHP\Syntax\Ast\ReservedTypeRef\ReservedType $typeName
     * @return \Devsense\PHP\Syntax\Ast\TypeRef
     */
    public function ReservedTypeReference($span, $typeName) {}

    /**
     * @param \Devsense\PHP\Text\Span $span
     * @param \Devsense\PHP\Syntax\Ast\LangElement $className
     * @return \Devsense\PHP\Syntax\Ast\TypeRef
     */
    public function NullableTypeReference($span, $className) {}

    /**
     * @param \Devsense\PHP\Text\Span $span
     * @param \Devsense\PHP\Syntax\Ast\LangElement $cond
     * @param \Devsense\PHP\Text\Span $parenthesesSpan
     * @param \Devsense\PHP\Syntax\Ast\LangElement $body
     * @return \Devsense\PHP\Syntax\Ast\LangElement
     */
    public function While($span, $cond, $parenthesesSpan, $body) {}

    /**
     * @param \Devsense\PHP\Text\Span $span
     * @param \Devsense\PHP\Syntax\Ast\LangElement $keyOpt
     * @param \Devsense\PHP\Syntax\Ast\LangElement $valueOpt
     * @return \Devsense\PHP\Syntax\Ast\LangElement
     */
    public function Yield($span, $keyOpt, $valueOpt) {}

    /**
     * @param \Devsense\PHP\Text\Span $span
     * @param \Devsense\PHP\Syntax\Ast\LangElement $fromExpr
     * @return \Devsense\PHP\Syntax\Ast\LangElement
     */
    public function YieldFrom($span, $fromExpr) {}

    /**
     * @param \Devsense\PHP\Text\Span $span
     * @param \Devsense\PHP\Syntax\Ast\PseudoConstUse\Types $type
     * @return \Devsense\PHP\Syntax\Ast\LangElement
     */
    public function PseudoConstUse($span, $type) {}

    /**
     * @param \Devsense\PHP\Text\Span $span
     * @param \Devsense\PHP\Syntax\Ast\LangElement $expression
     * @return \Devsense\PHP\Syntax\Ast\LangElement
     */
    public function ExpressionStmt($span, $expression) {}

    /**
     * @param \Devsense\PHP\Text\Span $span
     * @param \Devsense\PHP\Syntax\VariableName $name
     * @param \Devsense\PHP\Syntax\Ast\LangElement $initializerOpt
     * @return \Devsense\PHP\Syntax\Ast\LangElement
     */
    public function StaticVarDecl($span, $name, $initializerOpt) {}

    /**
     * @param \Devsense\PHP\Text\Span $span
     * @param \Devsense\PHP\Syntax\TranslatedQualifiedName $name
     * @return \Devsense\PHP\Syntax\Ast\LangElement
     */
    public function ConstUse($span, $name) {}

    /**
     * @param \Devsense\PHP\Text\Span $span
     * @param \Devsense\PHP\Syntax\Ast\TypeRef $tref
     * @param \Devsense\PHP\Syntax\Ast\LangElement $expr
     * @return \Devsense\PHP\Syntax\Ast\LangElement
     */
    public function ClassConstUse($span, $tref, $expr) {}

    /**
     * @param \Devsense\PHP\Text\Span $span
     * @param \Devsense\PHP\Syntax\Ast\LangElement $condExpr
     * @param \Devsense\PHP\Syntax\Ast\LangElement $trueExpr
     * @param \Devsense\PHP\Syntax\Ast\LangElement $falseExpr
     * @return \Devsense\PHP\Syntax\Ast\LangElement
     */
    public function ConditionalEx($span, $condExpr, $trueExpr, $falseExpr) {}

    /**
     * @param \Devsense\PHP\Text\Span $span
     * @param \Devsense\PHP\Syntax\Ast\TypeRef $classref
     * @param \Devsense\PHP\Syntax\Ast\CallSignature $signature
     * @return \Devsense\PHP\Syntax\Ast\LangElement
     */
    public function Attribute($span, $classref, $signature = null) {}

    /**
     * @param \Devsense\PHP\Text\Span $span
     * @param array $attributes
     * @return \Devsense\PHP\Syntax\Ast\LangElement
     */
    public function AttributeGroup($span, $attributes) {}

    /**
     * @param \Devsense\PHP\Text\Span $span
     * @param array $conditions
     * @param \Devsense\PHP\Syntax\Ast\LangElement $expression
     * @return \Devsense\PHP\Syntax\Ast\IMatchArm
     */
    public function MatchArm($span, $conditions, $expression) {}

}
