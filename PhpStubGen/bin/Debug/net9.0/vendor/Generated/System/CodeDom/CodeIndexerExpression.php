<?php
declare(strict_types=1);

namespace System\CodeDom;

/**
 * Stub generated from .NET type System.CodeDom.CodeIndexerExpression
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a reference to an indexer property of an object.
 */
class CodeIndexerExpression extends \System\CodeDom\CodeExpression
{
    /**
     * @var \System\CodeDom\CodeExpression
     * Gets or sets the target object that can be indexed.
     */
    public $TargetObject;

    /**
     * @var \System\CodeDom\CodeExpressionCollection
     * Gets the collection of indexes of the indexer expression.
     */
    public $Indices;

}
