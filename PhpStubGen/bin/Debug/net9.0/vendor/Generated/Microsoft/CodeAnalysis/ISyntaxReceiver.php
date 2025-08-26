<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.ISyntaxReceiver
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Receives notifications of each syntax node in the compilation before generation runs
 */
interface ISyntaxReceiver
{
    /**
     * Called for each  in the compilation
     * @param \Microsoft\CodeAnalysis\SyntaxNode $syntaxNode The current  being visited
     * @return void
     */
    public function OnVisitSyntaxNode($syntaxNode);

}
