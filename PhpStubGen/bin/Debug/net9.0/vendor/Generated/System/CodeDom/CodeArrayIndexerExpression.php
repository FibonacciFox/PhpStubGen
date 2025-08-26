<?php
declare(strict_types=1);

namespace System\CodeDom;

/**
 * Stub generated from .NET type System.CodeDom.CodeArrayIndexerExpression
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a reference to an index of an array.
 */
class CodeArrayIndexerExpression extends \System\CodeDom\CodeExpression
{
    /**
     * @var \System\CodeDom\CodeExpression
     * Gets or sets the target object of the array indexer.
     */
    public $TargetObject;

    /**
     * @var \System\CodeDom\CodeExpressionCollection
     * Gets or sets the index or indexes of the indexer expression.
     */
    public $Indices;

}
