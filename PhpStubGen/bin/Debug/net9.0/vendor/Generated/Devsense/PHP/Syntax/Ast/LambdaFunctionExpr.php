<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.LambdaFunctionExpr
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a lambda function declaration.
 */
class LambdaFunctionExpr extends \Devsense\PHP\Syntax\Ast\Expression implements \Devsense\PHP\Syntax\Ast\ILambdaExpression
{
    /**
     * @var \Devsense\PHP\Syntax\Ast\Operations
     * Expression operation.
     */
    public $Operation;

    /**
     * @var \Devsense\PHP\Ast\DocBlock\IDocBlock
     * instance or null reference.
     */
    public $PHPDoc;

    /**
     * @var \Devsense\PHP\Syntax\Ast\Signature
     */
    public $Signature;

    /**
     * @var \Devsense\PHP\Syntax\Ast\BlockStmt
     * Lambda body.
     */
    public $Body;

    /**
     * @var \Devsense\PHP\Syntax\Ast\Expression
     */
    public $Expression;

    /**
     * @var \Devsense\PHP\Text\Span
     * Span of the lambda header.
     */
    public $HeadingSpan;

    /**
     * @var \Devsense\PHP\Text\Span
     * Span of the parameters and the parentheses.
     */
    public $ParametersSpan;

    /**
     * @var \Devsense\PHP\Syntax\Ast\TypeRef
     * Return type if present.
     */
    public $ReturnType;

    /**
     * @var \Devsense\PHP\Syntax\PhpMemberAttributes
     * Modifiers,  or none.
     */
    public $Modifiers;

    /**
     * @var bool
     * Whether the function is 'static'.
     */
    public $IsStatic;

    /**
     * Call the right Visit* method on the given Visitor object.
     * @param \Devsense\PHP\Syntax\TreeVisitor $visitor Visitor to be called.
     * @return void
     */
    public function VisitMe($visitor) {}

    /**
     * @return bool
     */
    public function get_IsStatic() {}

    /**
     * @param bool $value
     * @return void
     */
    public function set_IsStatic($value) {}

}
