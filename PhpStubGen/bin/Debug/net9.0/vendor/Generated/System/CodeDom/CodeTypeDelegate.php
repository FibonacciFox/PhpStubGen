<?php
declare(strict_types=1);

namespace System\CodeDom;

/**
 * Stub generated from .NET type System.CodeDom.CodeTypeDelegate
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a delegate declaration.
 */
class CodeTypeDelegate extends \System\CodeDom\CodeTypeDeclaration
{
    /**
     * @var \System\CodeDom\CodeTypeReference
     * Gets or sets the return type of the delegate.
     */
    public $ReturnType;

    /**
     * @var \System\CodeDom\CodeParameterDeclarationExpressionCollection
     * Gets the parameters of the delegate.
     */
    public $Parameters;

}
