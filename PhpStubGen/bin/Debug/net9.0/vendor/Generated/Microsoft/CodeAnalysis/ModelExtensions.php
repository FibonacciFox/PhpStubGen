<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.ModelExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class ModelExtensions
{
    /**
     * @method \Microsoft\CodeAnalysis\ControlFlowAnalysis AnalyzeControlFlow(\Microsoft\CodeAnalysis\SemanticModel $semanticModel, \Microsoft\CodeAnalysis\SyntaxNode $firstStatement, \Microsoft\CodeAnalysis\SyntaxNode $lastStatement)
     * @method \Microsoft\CodeAnalysis\DataFlowAnalysis AnalyzeDataFlow(\Microsoft\CodeAnalysis\SemanticModel $semanticModel, \Microsoft\CodeAnalysis\SyntaxNode $firstStatement, \Microsoft\CodeAnalysis\SyntaxNode $lastStatement)
     */
    /**
     * Gets symbol information about a syntax node.
     * @param \Microsoft\CodeAnalysis\SemanticModel $semanticModel
     * @param \Microsoft\CodeAnalysis\SyntaxNode $node The syntax node to get semantic information for.
     * @param \System\Threading\CancellationToken $cancellationToken A cancellation token that can be used to cancel the process of obtaining the semantic info.
     * @return \Microsoft\CodeAnalysis\SymbolInfo
     */
    public static function GetSymbolInfo($semanticModel, $node, $cancellationToken = null) {}

    /**
     * Binds the node in the context of the specified location and get semantic information such as type, symbols and diagnostics. This method is used to get semantic information about an expression that did not actually appear in the source code.
     * @param \Microsoft\CodeAnalysis\SemanticModel $semanticModel
     * @param int $position A character position used to identify a declaration scope and accessibility. This character position must be within the FullSpan of the Root syntax node in this SemanticModel.
     * @param \Microsoft\CodeAnalysis\SyntaxNode $expression A syntax node that represents a parsed expression. This syntax node need not and typically does not appear in the source code referred to  SemanticModel instance.
     * @param \Microsoft\CodeAnalysis\SpeculativeBindingOption $bindingOption Indicates whether to binding the expression as a full expressions, or as a type or namespace. If SpeculativeBindingOption.BindAsTypeOrNamespace is supplied, then expression should derive from TypeSyntax.
     * @return \Microsoft\CodeAnalysis\SymbolInfo The semantic information for the topmost node of the expression.
     */
    public static function GetSpeculativeSymbolInfo($semanticModel, $position, $expression, $bindingOption) {}

    /**
     * Gets type information about a syntax node.
     * @param \Microsoft\CodeAnalysis\SemanticModel $semanticModel
     * @param \Microsoft\CodeAnalysis\SyntaxNode $node The syntax node to get semantic information for.
     * @param \System\Threading\CancellationToken $cancellationToken A cancellation token that can be used to cancel the process of obtaining the semantic info.
     * @return \Microsoft\CodeAnalysis\TypeInfo
     */
    public static function GetTypeInfo($semanticModel, $node, $cancellationToken = null) {}

    /**
     * If "nameSyntax" resolves to an alias name, return the IAliasSymbol corresponding to A. Otherwise return null.
     * @param \Microsoft\CodeAnalysis\SemanticModel $semanticModel
     * @param \Microsoft\CodeAnalysis\SyntaxNode $nameSyntax Name to get alias info for.
     * @param \System\Threading\CancellationToken $cancellationToken A cancellation token that can be used to cancel the process of obtaining the alias information.
     * @return \Microsoft\CodeAnalysis\IAliasSymbol
     */
    public static function GetAliasInfo($semanticModel, $nameSyntax, $cancellationToken = null) {}

    /**
     * Binds the name in the context of the specified location and sees if it resolves to an alias name. If it does, return the AliasSymbol corresponding to it. Otherwise, return null.
     * @param \Microsoft\CodeAnalysis\SemanticModel $semanticModel
     * @param int $position A character position used to identify a declaration scope and accessibility. This character position must be within the FullSpan of the Root syntax node in this SemanticModel.
     * @param \Microsoft\CodeAnalysis\SyntaxNode $nameSyntax A syntax node that represents a name. This syntax node need not and typically does not appear in the source code referred to by the SemanticModel instance.
     * @param \Microsoft\CodeAnalysis\SpeculativeBindingOption $bindingOption Indicates whether to binding the name as a full expression, or as a type or namespace. If SpeculativeBindingOption.BindAsTypeOrNamespace is supplied, then expression should derive from TypeSyntax.
     * @return \Microsoft\CodeAnalysis\IAliasSymbol
     */
    public static function GetSpeculativeAliasInfo($semanticModel, $position, $nameSyntax, $bindingOption) {}

    /**
     * Binds the node in the context of the specified location and get semantic information such as type, symbols and diagnostics. This method is used to get semantic information about an expression that did not actually appear in the source code.
     * @param \Microsoft\CodeAnalysis\SemanticModel $semanticModel
     * @param int $position A character position used to identify a declaration scope and accessibility. This character position must be within the FullSpan of the Root syntax node in this SemanticModel.
     * @param \Microsoft\CodeAnalysis\SyntaxNode $expression A syntax node that represents a parsed expression. This syntax node need not and typically does not appear in the source code referred to  SemanticModel instance.
     * @param \Microsoft\CodeAnalysis\SpeculativeBindingOption $bindingOption Indicates whether to binding the expression as a full expressions, or as a type or namespace. If SpeculativeBindingOption.BindAsTypeOrNamespace is supplied, then expression should derive from TypeSyntax.
     * @return \Microsoft\CodeAnalysis\TypeInfo The semantic information for the topmost node of the expression.
     */
    public static function GetSpeculativeTypeInfo($semanticModel, $position, $expression, $bindingOption) {}

    /**
     * Gets the symbol associated with a declaration syntax node.
     * @param \Microsoft\CodeAnalysis\SemanticModel $semanticModel
     * @param \Microsoft\CodeAnalysis\SyntaxNode $declaration A syntax node that is a declaration. This can be any type derived from MemberDeclarationSyntax, TypeDeclarationSyntax, EnumDeclarationSyntax, NamespaceDeclarationSyntax, ParameterSyntax, TypeParameterSyntax, or the alias part of a UsingDirectiveSyntax
     * @param \System\Threading\CancellationToken $cancellationToken The cancellation token.
     * @return \Microsoft\CodeAnalysis\ISymbol The symbol declared by the node or null if the node is not a declaration.
     */
    public static function GetDeclaredSymbol($semanticModel, $declaration, $cancellationToken = null) {}

    /**
     * Analyze control-flow within a part of a method body.
     * @param \Microsoft\CodeAnalysis\SemanticModel $semanticModel
     * @param \Microsoft\CodeAnalysis\SyntaxNode $statement
     * @return \Microsoft\CodeAnalysis\ControlFlowAnalysis
     */
    public static function AnalyzeControlFlow($semanticModel, $statement) {}

    /**
     * Analyze data-flow within a part of a method body.
     * @param \Microsoft\CodeAnalysis\SemanticModel $semanticModel
     * @param \Microsoft\CodeAnalysis\SyntaxNode $statementOrExpression
     * @return \Microsoft\CodeAnalysis\DataFlowAnalysis
     */
    public static function AnalyzeDataFlow($semanticModel, $statementOrExpression) {}

}
