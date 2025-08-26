<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.FunctionDecl
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a function declaration.
 */
class FunctionDecl extends \Devsense\PHP\Syntax\Ast\Statement implements \Devsense\PHP\Syntax\Ast\INamedFunctionDeclaration
{
    /**
     * @var \Devsense\PHP\Syntax\NameRef
     */
    public $Name;

    /**
     * @var \Devsense\PHP\Syntax\Ast\Signature
     */
    public $Signature;

    /**
     * @var \Devsense\PHP\Syntax\Ast\TypeSignature
     */
    public $TypeSignature;

    /**
     * @var \Devsense\PHP\Syntax\Ast\BlockStmt
     */
    public $Body;

    /**
     * @var bool
     * Gets value indicating whether the function is declared conditionally.
     */
    public $IsConditional;

    /**
     * @var \Devsense\PHP\Syntax\PhpMemberAttributes
     * Gets function declaration attributes.
     */
    public $MemberAttributes;

    /**
     * @var \Devsense\PHP\Text\Span
     */
    public $ParametersSpan;

    /**
     * @var \Devsense\PHP\Text\Span
     * Span of the entire method header.
     */
    public $HeadingSpan;

    /**
     * @var \Devsense\PHP\Syntax\Ast\TypeRef
     */
    public $ReturnType;

    /**
     * @var \Devsense\PHP\Ast\DocBlock\IDocBlock
     * instance or null reference.
     */
    public $PHPDoc;

    /**
     * Call the right Visit* method on the given Visitor object.
     * @param \Devsense\PHP\Syntax\TreeVisitor $visitor Visitor to be called.
     * @return void
     */
    public function VisitMe($visitor) {}

    /**
     * @return \Devsense\PHP\Syntax\NameRef
     */
    public function get_Name() {}

}
