<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.YieldEx
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents yield expression for the support for PHP Generator.
 */
class YieldEx extends \Devsense\PHP\Syntax\Ast\Expression implements \Devsense\PHP\Syntax\Ast\IYieldLikeEx
{
    /**
     * @var \Devsense\PHP\Syntax\Ast\Operations
     */
    public $Operation;

    /**
     * @var \Devsense\PHP\Syntax\Ast\Expression
     * Represents the key expression in case of yield key => value form. Can be a null reference in case of key is not provided.
     */
    public $KeyExpr;

    /**
     * @var \Devsense\PHP\Syntax\Ast\Expression
     * Represents the value expression in case of yield key => value or yield value forms. Can be a null reference in case of yield is used in read context. (see Generator::send()).
     */
    public $ValueExpr;

    /**
     * @param \Devsense\PHP\Syntax\TreeVisitor $visitor
     * @return void
     */
    public function VisitMe($visitor) {}

}
