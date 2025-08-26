<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.ICompilationUnitSyntax
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Interface implemented by any node that is the root 'CompilationUnit' of a .  i.e. any node returned by  where is  will implement this interface.  This interface provides a common way to both easily find the root of a given any , as well as a common way for handling the special that is needed to store all final trivia in a that is not owned by any other .
 */
interface ICompilationUnitSyntax
{
    /**
     * @property \Microsoft\CodeAnalysis\SyntaxToken $EndOfFileToken Represents the end of the source file. This  may have (whitespace, comments, directives) attached to it.
     */
}
