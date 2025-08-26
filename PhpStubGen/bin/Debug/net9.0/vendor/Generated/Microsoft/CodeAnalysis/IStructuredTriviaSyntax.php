<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.IStructuredTriviaSyntax
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the root node of a structured trivia tree (for example, a preprocessor directive or a documentation comment). From this root node you can traverse back up to the containing trivia in the outer tree that contains it.
 */
interface IStructuredTriviaSyntax
{
    /**
     * @property \Microsoft\CodeAnalysis\SyntaxTrivia $ParentTrivia Returns the parent trivia syntax for this structured trivia syntax.
     */
}
