<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\Semantics;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.Semantics.BoundRoutineName
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Direct or indirect routine name.
 */
class BoundRoutineName extends \Pchp\CodeAnalysis\Semantics\BoundOperation implements \Pchp\CodeAnalysis\Semantics\IPhpOperation
{
    /**
     * @var \Devsense\PHP\Syntax\QualifiedName
     */
    public $NameValue;

    /**
     * @var \Pchp\CodeAnalysis\Semantics\BoundExpression
     */
    public $NameExpression;

    /**
     * @var bool
     */
    public $IsDirect;

    /**
     * @var \Microsoft\CodeAnalysis\OperationKind
     */
    public $Kind;

    /**
     * @var \Devsense\PHP\Syntax\Ast\LangElement
     */
    public $PhpSyntax;

    /**
     * Gets  as string if the name is known. Otherwise (when  is used instead), throws  exception.
     * @return string
     */
    public function ToStringOrThrow() {}

    /**
     * @return string
     */
    public function ToString() {}

    /**
     * @param \Devsense\PHP\Syntax\QualifiedName $name
     * @param \Pchp\CodeAnalysis\Semantics\BoundExpression $nameExpr
     * @return \Pchp\CodeAnalysis\Semantics\BoundRoutineName
     */
    public function Update($name, $nameExpr) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\OperationVisitor $visitor
     * @return void
     */
    public function Accept($visitor) {}

    /**
     * @return \Devsense\PHP\Syntax\Ast\LangElement
     */
    public function get_PhpSyntax() {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\LangElement $value
     * @return void
     */
    public function set_PhpSyntax($value) {}

}
