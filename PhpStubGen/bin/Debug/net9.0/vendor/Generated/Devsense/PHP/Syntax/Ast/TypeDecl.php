<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.TypeDecl
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a class or an interface declaration.
 */
abstract class TypeDecl extends \Devsense\PHP\Syntax\Ast\Statement
{
    /**
     * @var \Devsense\PHP\Syntax\NameRef
     * Type name or empty name in case of anonymous type.
     */
    public $Name;

    /**
     * @var \Devsense\PHP\Syntax\QualifiedName
     * Gets full type name including containing namespace.
     */
    public $QualifiedName;

    /**
     * @var \Devsense\PHP\Syntax\Ast\INamedTypeRef
     * Name of the base class.
     */
    public $BaseClass;

    /**
     * @var \Devsense\PHP\Syntax\PhpMemberAttributes
     */
    public $MemberAttributes;

    /**
     * @var array
     * Implemented interface name indices.
     */
    public $ImplementsList;

    /**
     * @var \Devsense\PHP\Syntax\Ast\TypeSignature
     * Type parameters.
     */
    public $TypeSignature;

    /**
     * @var \Devsense\PHP\Text\Span
     */
    public $HeadingSpan;

    /**
     * @var \Devsense\PHP\Text\Span
     */
    public $BodySpan;

    /**
     * @var bool
     * Indicates if type was decorated with partial keyword (Pure mode only).
     */
    public $PartialKeyword;

    /**
     * @var bool
     * Gets value indicating whether the declaration is conditional.
     */
    public $IsConditional;

    /**
     * @var \Devsense\PHP\Ast\DocBlock\IDocBlock
     * instance or null reference.
     */
    public $PHPDoc;

}
