<?php
declare(strict_types=1);

namespace System\CodeDom;

/**
 * Stub generated from .NET type System.CodeDom.CodeTypeMember
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides a base class for a member of a type. Type members include fields, methods, properties, constructors and nested types.
 */
class CodeTypeMember extends \System\CodeDom\CodeObject
{
    /**
     * @var string
     * Gets or sets the name of the member.
     */
    public $Name;

    /**
     * @var \System\CodeDom\MemberAttributes
     * Gets or sets the attributes of the member.
     */
    public $Attributes;

    /**
     * @var \System\CodeDom\CodeAttributeDeclarationCollection
     * Gets or sets the custom attributes of the member.
     */
    public $CustomAttributes;

    /**
     * @var \System\CodeDom\CodeLinePragma
     * Gets or sets the line on which the type member statement occurs.
     */
    public $LinePragma;

    /**
     * @var \System\CodeDom\CodeCommentStatementCollection
     * Gets the collection of comments for the type member.
     */
    public $Comments;

    /**
     * @var \System\CodeDom\CodeDirectiveCollection
     * Gets the start directives for the member.
     */
    public $StartDirectives;

    /**
     * @var \System\CodeDom\CodeDirectiveCollection
     * Gets the end directives for the member.
     */
    public $EndDirectives;

}
