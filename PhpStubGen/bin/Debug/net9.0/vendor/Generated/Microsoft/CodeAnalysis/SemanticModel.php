<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.SemanticModel
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Allows asking semantic questions about a tree of syntax nodes in a Compilation. Typically, an instance is obtained by a call to GetBinding on a Compilation or Compilation.
 */
abstract class SemanticModel
{
    /**
     * @var string
     * Gets the source language ("C#" or "Visual Basic").
     */
    public $Language;

    /**
     * @var \Microsoft\CodeAnalysis\Compilation
     * The compilation this model was obtained from.
     */
    public $Compilation;

    /**
     * @var \Microsoft\CodeAnalysis\SyntaxTree
     * The syntax tree this model was obtained from.
     */
    public $SyntaxTree;

    /**
     * @var bool
     * Returns true if this is a SemanticModel that ignores accessibility rules when answering semantic questions.
     */
    public $IgnoresAccessibility;

    /**
     * @var bool
     * Returns true if this is a speculative semantic model created with any of the TryGetSpeculativeSemanticModel methods.
     */
    public $IsSpeculativeSemanticModel;

    /**
     * @var int
     * If this is a speculative semantic model, returns the original position at which the speculative model was created. Otherwise, returns 0.
     */
    public $OriginalPositionForSpeculation;

    /**
     * @var \Microsoft\CodeAnalysis\SemanticModel
     * If this is a speculative semantic model, then returns its parent semantic model. Otherwise, returns null.
     */
    public $ParentModel;

    /**
     * Gets the operation corresponding to the expression or statement syntax node.
     * @param \Microsoft\CodeAnalysis\SyntaxNode $node The expression or statement syntax node.
     * @param \System\Threading\CancellationToken $cancellationToken An optional cancellation token.
     * @return \Microsoft\CodeAnalysis\IOperation
     */
    public function GetOperation($node, $cancellationToken = null) {}

    /**
     * Given a position in the SyntaxTree for this SemanticModel returns the innermost Symbol that the position is considered inside of.
     * @param int $position
     * @param \System\Threading\CancellationToken $cancellationToken
     * @return \Microsoft\CodeAnalysis\ISymbol
     */
    public function GetEnclosingSymbol($position, $cancellationToken = null) {}

    /**
     * Determines if the symbol is accessible from the specified location.
     * @param int $position A character position used to identify a declaration scope and accessibility. This character position must be within the FullSpan of the Root syntax node in this SemanticModel.
     * @param \Microsoft\CodeAnalysis\ISymbol $symbol The symbol that we are checking to see if it accessible.
     * @return bool True if "symbol is accessible, false otherwise.
     */
    public function IsAccessible($position, $symbol) {}

    /**
     * Field-like events can be used as fields in types that can access private members of the declaring type of the event.
     * @param int $position
     * @param \Microsoft\CodeAnalysis\IEventSymbol $eventSymbol
     * @return bool
     */
    public function IsEventUsableAsField($position, $eventSymbol) {}

    /**
     * If  is an identifier name syntax node, return the  corresponding to it.
     * @param \Microsoft\CodeAnalysis\SyntaxNode $nameSyntax The nameSyntax node to get semantic information for.
     * @return \Microsoft\CodeAnalysis\PreprocessingSymbolInfo
     */
    public function GetPreprocessingSymbolInfo($nameSyntax) {}

    /**
     * Gets the  at a position in the file.
     * @param int $position The position to get the context for.
     * @return \Microsoft\CodeAnalysis\NullableContext
     */
    public function GetNullableContext($position) {}

}
