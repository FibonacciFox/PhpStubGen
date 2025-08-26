<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.ArrayItem
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Indexed array item.
 */
class ArrayItem extends \System\ValueType
{
    /**
     * @var \Devsense\PHP\Syntax\Ast\IExpression
     * Optional. Array item index expression.
     */
    public $Index;

    /**
     * @var \Devsense\PHP\Syntax\Ast\IExpression
     * Array item value expression.
     */
    public $Value;

    /**
     * @var bool
     */
    public $IsByRef;

    /**
     * @var bool
     */
    public $IsSpreadItem;

    /**
     * @var bool
     * The value is not initialized.
     */
    public $IsDefault;

    /**
     * @param \Devsense\PHP\Syntax\Ast\Expression $index
     * @param \Devsense\PHP\Syntax\Ast\Expression $value
     * @return \Devsense\PHP\Syntax\Ast\ArrayItem
     */
    public static function CreateValueItem($index, $value) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\Expression $index
     * @param \Devsense\PHP\Syntax\Ast\VariableUse $refToGet
     * @return \Devsense\PHP\Syntax\Ast\ArrayItem
     */
    public static function CreateByRefItem($index, $refToGet) {}

    /**
     * @param \Devsense\PHP\Syntax\Ast\Expression $expression
     * @return \Devsense\PHP\Syntax\Ast\ArrayItem
     */
    public static function CreateSpreadItem($expression) {}

}
