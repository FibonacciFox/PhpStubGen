<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.FieldDecl
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a field declaration.
 */
class FieldDecl extends \Devsense\PHP\Syntax\Ast\LangElement
{
    /**
     * @var \Devsense\PHP\Syntax\VariableName
     * Gets a name of the field.
     */
    public $Name;

    /**
     * @var \Devsense\PHP\Text\Span
     * Span of the property name.
     */
    public $NameSpan;

    /**
     * @var \Devsense\PHP\Syntax\Ast\Expression
     * Initial value of the field represented by compile time evaluated expression. After analysis represented by Literal or ConstantUse or ArrayEx with constant parameters. Can be null.
     */
    public $Initializer;

    /**
     * @var bool
     * Determines whether the field has an initializer.
     */
    public $HasInitVal;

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

}
