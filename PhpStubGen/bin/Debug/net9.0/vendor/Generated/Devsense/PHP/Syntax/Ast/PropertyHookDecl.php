<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.PropertyHookDecl
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class PropertyHookDecl extends \Devsense\PHP\Syntax\Ast\LangElement implements \Devsense\PHP\Syntax\Ast\INamedFunctionDeclaration
{
    /**
     * @var \Devsense\PHP\Syntax\PhpMemberAttributes
     * Gets the type hook modifiers.
     */
    public $Modifiers;

    /**
     * @var \Devsense\PHP\Syntax\NameRef
     */
    public $Name;

    /**
     * @var \Devsense\PHP\Syntax\Ast\Signature
     */
    public $Signature;

    /**
     * @var \Devsense\PHP\Syntax\Ast\TypeRef
     * Always null. Property type is specified using .
     */
    public $ReturnType;

    /**
     * @var \Devsense\PHP\Syntax\Ast\ILangElement
     */
    public $Body;

    /**
     * @var \Devsense\PHP\Ast\DocBlock\IDocBlock
     * instance or null reference.
     */
    public $PHPDoc;

    /**
     * @param \Devsense\PHP\Syntax\TreeVisitor $visitor
     * @return void
     */
    public function VisitMe($visitor) {}

    /**
     * @return \Devsense\PHP\Syntax\NameRef
     */
    public function get_Name() {}

}
