<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.PropertyDecl
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a property with hooks.
 */
class PropertyDecl extends \Devsense\PHP\Syntax\Ast\TypeMemberDecl
{
    /**
     * @var \Devsense\PHP\Syntax\Ast\TypeRef
     * Optional, property type.
     */
    public $Type;

    /**
     * @var \Devsense\PHP\Syntax\VariableNameRef
     */
    public $Name;

    /**
     * @var \Devsense\PHP\Syntax\Ast\IExpression
     */
    public $InitialValue;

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
