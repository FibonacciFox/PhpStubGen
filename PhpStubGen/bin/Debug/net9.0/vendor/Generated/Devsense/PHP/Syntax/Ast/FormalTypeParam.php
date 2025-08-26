<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.FormalTypeParam
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class FormalTypeParam extends \Devsense\PHP\Syntax\Ast\LangElement
{
    /**
     * @var \Devsense\PHP\Syntax\Name
     */
    public $Name;

    /**
     * @var \System\Object
     * Either , , or null.
     */
    public $DefaultType;

    /**
     * Call the right Visit* method on the given Visitor object.
     * @param \Devsense\PHP\Syntax\TreeVisitor $visitor Visitor to be called.
     * @return void
     */
    public function VisitMe($visitor) {}

}
