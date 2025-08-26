<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.DocumentationCommentId
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * APIs for constructing documentation comment id's, and finding symbols that match ids.
 */
abstract class DocumentationCommentId
{
    /**
     * Creates an id string used by external documentation comment files to identify declarations of types, namespaces, methods, properties, etc.
     * @param \Microsoft\CodeAnalysis\ISymbol $symbol
     * @return string
     */
    public static function CreateDeclarationId($symbol) {}

    /**
     * Creates an id string used to reference type symbols (not strictly declarations, includes arrays, pointers, type parameters, etc.)
     * @param \Microsoft\CodeAnalysis\ISymbol $symbol
     * @return string
     */
    public static function CreateReferenceId($symbol) {}

    /**
     * Gets the first declaration symbol that matches the declaration id string, order undefined.
     * @param string $id
     * @param \Microsoft\CodeAnalysis\Compilation $compilation
     * @return \Microsoft\CodeAnalysis\ISymbol
     */
    public static function GetFirstSymbolForDeclarationId($id, $compilation) {}

    /**
     * Gets the first symbol that matches the reference id string, order undefined.
     * @param string $id
     * @param \Microsoft\CodeAnalysis\Compilation $compilation
     * @return \Microsoft\CodeAnalysis\ISymbol
     */
    public static function GetFirstSymbolForReferenceId($id, $compilation) {}

}
