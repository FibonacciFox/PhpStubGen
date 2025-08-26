<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\Semantics;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.Semantics.BoundVariableName
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Direct or indirect variable name.
 */
class BoundVariableName extends \Pchp\CodeAnalysis\Semantics\BoundOperation implements \Pchp\CodeAnalysis\Semantics\IPhpOperation
{
    /**
     * @var \Devsense\PHP\Syntax\VariableName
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
     * @param \System\Object $obj
     * @return bool
     */
    public function Equals($obj) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

    /**
     * @param \Devsense\PHP\Syntax\VariableName $name
     * @param \Pchp\CodeAnalysis\Semantics\BoundExpression $nameExpr
     * @return \Pchp\CodeAnalysis\Semantics\BoundVariableName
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
