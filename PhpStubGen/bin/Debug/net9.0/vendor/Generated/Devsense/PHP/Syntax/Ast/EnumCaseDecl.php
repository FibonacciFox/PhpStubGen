<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.EnumCaseDecl
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the enum case declaration.
 */
class EnumCaseDecl extends \Devsense\PHP\Syntax\Ast\TypeMemberDecl
{
    /**
     * @var \Devsense\PHP\Syntax\Ast\Expression
     * Optional. The case value.
     */
    public $Expression;

    /**
     * @var \Devsense\PHP\Syntax\NameRef
     * The case name. Enum names are case-insensitive.
     */
    public $Name;

    /**
     * @param \Devsense\PHP\Syntax\TreeVisitor $visitor
     * @return void
     */
    public function VisitMe($visitor) {}

}
