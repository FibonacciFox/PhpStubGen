<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.GlobalConstUse
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Global constant use (constants defined by define function).
 */
class GlobalConstUse extends \Devsense\PHP\Syntax\Ast\ConstantUse
{
    /**
     * @var \Devsense\PHP\Syntax\Ast\Operations
     */
    public $Operation;

    /**
     * @var \Devsense\PHP\Syntax\TranslatedQualifiedName
     * Complete translated name, contians translated, original and fallback names.
     */
    public $FullName;

    /**
     * @var \Devsense\PHP\Syntax\QualifiedName
     */
    public $Name;

    /**
     * Call the right Visit* method on the given Visitor object.
     * @param \Devsense\PHP\Syntax\TreeVisitor $visitor Visitor to be called.
     * @return void
     */
    public function VisitMe($visitor) {}

}
