<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.MethodDecl
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a method declaration.
 */
class MethodDecl extends \Devsense\PHP\Syntax\Ast\TypeMemberDecl implements \Devsense\PHP\Syntax\Ast\INamedFunctionDeclaration
{
    /**
     * @var \Devsense\PHP\Syntax\NameRef
     * Name of the method.
     */
    public $Name;

    /**
     * @var \Devsense\PHP\Syntax\Ast\Signature
     * Method signature containing all the parameters and parentheses.
     */
    public $Signature;

    /**
     * @var \Devsense\PHP\Syntax\Ast\TypeSignature
     * Type parameter signatture for generics.
     */
    public $TypeSignature;

    /**
     * @var \Devsense\PHP\Syntax\Ast\BlockStmt
     * Method content.
     */
    public $Body;

    /**
     * @var array
     * Parameters used to initialize the base class. Not used.
     */
    public $BaseCtorParams;

    /**
     * @var \Devsense\PHP\Text\Span
     * Span of the entire signature.
     */
    public $ParametersSpan;

    /**
     * @var \Devsense\PHP\Text\Span
     * Span of the entire method header.
     */
    public $HeadingSpan;

    /**
     * @var \Devsense\PHP\Syntax\Ast\TypeRef
     * Return type hint, optional.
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
