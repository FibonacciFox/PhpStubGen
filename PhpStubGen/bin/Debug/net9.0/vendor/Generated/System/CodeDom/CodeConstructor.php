<?php
declare(strict_types=1);

namespace System\CodeDom;

/**
 * Stub generated from .NET type System.CodeDom.CodeConstructor
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a declaration for an instance constructor of a type.
 */
class CodeConstructor extends \System\CodeDom\CodeMemberMethod
{
    /**
     * @var \System\CodeDom\CodeExpressionCollection
     * Gets the collection of base constructor arguments.
     */
    public $BaseConstructorArgs;

    /**
     * @var \System\CodeDom\CodeExpressionCollection
     * Gets the collection of chained constructor arguments.
     */
    public $ChainedConstructorArgs;

}
