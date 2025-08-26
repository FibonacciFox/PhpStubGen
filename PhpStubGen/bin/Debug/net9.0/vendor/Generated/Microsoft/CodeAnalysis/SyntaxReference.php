<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.SyntaxReference
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A reference to a syntax node.
 */
abstract class SyntaxReference
{
    /**
     * @var \Microsoft\CodeAnalysis\SyntaxTree
     * The syntax tree that this references a node within.
     */
    public $SyntaxTree;

    /**
     * @var \Microsoft\CodeAnalysis\Text\TextSpan
     * The span of the node referenced.
     */
    public $Span;

    /**
     * Retrieves the original referenced syntax node. This action may cause a parse to happen to recover the syntax node.
     * @param \System\Threading\CancellationToken $cancellationToken
     * @return \Microsoft\CodeAnalysis\SyntaxNode The original referenced syntax node.
     */
    public function GetSyntax($cancellationToken = null) {}

}
