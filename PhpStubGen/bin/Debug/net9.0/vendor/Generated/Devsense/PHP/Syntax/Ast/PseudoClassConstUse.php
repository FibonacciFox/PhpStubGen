<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.PseudoClassConstUse
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Pseudo class constant use.
 */
class PseudoClassConstUse extends \Devsense\PHP\Syntax\Ast\ClassConstUse
{
    /**
     * @var \Devsense\PHP\Syntax\Ast\PseudoClassConstUse\Types
     * Type of pseudoconstant
     */
    public $Type;

    /**
     * @var \Devsense\PHP\Syntax\VariableName
     */
    public $Name;

    /**
     * @var \Devsense\PHP\Text\Span
     */
    public $NamePosition;

    /**
     * Gets string representation of .
     * @param \Devsense\PHP\Syntax\Ast\PseudoClassConstUse\Types $type
     * @return \Devsense\PHP\Syntax\VariableName
     */
    public static function TypeToName($type) {}

    /**
     * @param \Devsense\PHP\Syntax\TreeVisitor $visitor
     * @return void
     */
    public function VisitMe($visitor) {}

}
