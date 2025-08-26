<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.IOperation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Root type for representing the abstract semantics of C# and VB statements and expressions.
 */
interface IOperation
{
    /**
     * @property \Microsoft\CodeAnalysis\IOperation $Parent IOperation that has this operation as a child
     * @property \Microsoft\CodeAnalysis\OperationKind $Kind Identifies the kind of the operation.
     * @property \Microsoft\CodeAnalysis\SyntaxNode $Syntax Syntax that was analyzed to produce the operation.
     * @property \Microsoft\CodeAnalysis\ITypeSymbol $Type Result type of the operation, or null if the operation does not produce a result.
     * @property string $Language The source language of the IOperation. Possible values are  and .
     * @property bool $IsImplicit Set to True if compiler generated /implicitly computed by compiler code
     * @property \Microsoft\CodeAnalysis\SemanticModel $SemanticModel Optional semantic model that was used to generate this operation. Non-null for operations generated from source with  API and operation callbacks made to analyzers. Null for operations inside a .
     */
    /**
     * @param \Microsoft\CodeAnalysis\Operations\OperationVisitor $visitor
     * @return void
     */
    public function Accept($visitor);

}
