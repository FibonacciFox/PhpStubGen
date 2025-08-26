<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.SyntaxWalker
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Walks the syntax tree, allowing subclasses to operate on all nodes, token and trivia.  The walker will perform a depth first walk of the tree.
 */
abstract class SyntaxWalker
{
    /**
     * Called when the walker visits a node.  This method may be overridden if subclasses want to handle the node.  Overrides should call back into this base method if they want the children of this node to be visited.
     * @param \Microsoft\CodeAnalysis\SyntaxNode $node The current node that the walker is visiting.
     * @return void
     */
    public function Visit($node) {}

}
