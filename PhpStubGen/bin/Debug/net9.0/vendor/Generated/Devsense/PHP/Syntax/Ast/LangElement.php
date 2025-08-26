<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.LangElement
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Base class for all AST nodes representing PHP language Elements - statements and expressions.
 */
abstract class LangElement extends \Devsense\PHP\Syntax\Ast\AstNode implements \Devsense\PHP\Syntax\Ast\ILangElement
{
    /**
     * @var \Devsense\PHP\Syntax\Ast\ILangElement
     * Gets the parent symbol in the AST hierarchy.
     */
    public $ContainingElement;

    /**
     * @var \Devsense\PHP\Syntax\Ast\NamespaceDecl
     * Gets reference to containing namespace scope or null in case of global namespace.
     */
    public $ContainingNamespace;

    /**
     * @var \Devsense\PHP\Syntax\Ast\TypeDecl
     * Gets reference to containing type declaration.
     */
    public $ContainingType;

    /**
     * @var \Devsense\PHP\Syntax\SourceUnit
     * Gets reference to containing source unit.
     */
    public $ContainingSourceUnit;

    /**
     * @var \Devsense\PHP\Text\Span
     * Position of the element in source file.
     */
    public $Span;

    /**
     * In derived classes, calls Visit* on the given visitor object.
     * @param \Devsense\PHP\Syntax\TreeVisitor $visitor Visitor.
     * @return void
     */
    public function VisitMe($visitor) {}

    /**
     * @return \Devsense\PHP\Syntax\Ast\ILangElement
     */
    public function get_ContainingElement() {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\ILangElement $value
     * @return void
     */
    public function set_ContainingElement($value) {}

}
