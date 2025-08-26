<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.AttributeData
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class AttributeData
{
    /**
     * @var \Microsoft\CodeAnalysis\INamedTypeSymbol
     * The attribute class.
     */
    public $AttributeClass;

    /**
     * @var \Microsoft\CodeAnalysis\IMethodSymbol
     * The constructor on the attribute class.
     */
    public $AttributeConstructor;

    /**
     * @var \Microsoft\CodeAnalysis\SyntaxReference
     */
    public $ApplicationSyntaxReference;

}
