<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.SymbolVisitor
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class SymbolVisitor
{
    /**
     * @param \Microsoft\CodeAnalysis\ISymbol $symbol
     * @return void
     */
    public function Visit($symbol) {}

    /**
     * @param \Microsoft\CodeAnalysis\ISymbol $symbol
     * @return void
     */
    public function DefaultVisit($symbol) {}

    /**
     * @param \Microsoft\CodeAnalysis\IAliasSymbol $symbol
     * @return void
     */
    public function VisitAlias($symbol) {}

    /**
     * @param \Microsoft\CodeAnalysis\IArrayTypeSymbol $symbol
     * @return void
     */
    public function VisitArrayType($symbol) {}

    /**
     * @param \Microsoft\CodeAnalysis\IAssemblySymbol $symbol
     * @return void
     */
    public function VisitAssembly($symbol) {}

    /**
     * @param \Microsoft\CodeAnalysis\IDiscardSymbol $symbol
     * @return void
     */
    public function VisitDiscard($symbol) {}

    /**
     * @param \Microsoft\CodeAnalysis\IDynamicTypeSymbol $symbol
     * @return void
     */
    public function VisitDynamicType($symbol) {}

    /**
     * @param \Microsoft\CodeAnalysis\IEventSymbol $symbol
     * @return void
     */
    public function VisitEvent($symbol) {}

    /**
     * @param \Microsoft\CodeAnalysis\IFieldSymbol $symbol
     * @return void
     */
    public function VisitField($symbol) {}

    /**
     * @param \Microsoft\CodeAnalysis\ILabelSymbol $symbol
     * @return void
     */
    public function VisitLabel($symbol) {}

    /**
     * @param \Microsoft\CodeAnalysis\ILocalSymbol $symbol
     * @return void
     */
    public function VisitLocal($symbol) {}

    /**
     * @param \Microsoft\CodeAnalysis\IMethodSymbol $symbol
     * @return void
     */
    public function VisitMethod($symbol) {}

    /**
     * @param \Microsoft\CodeAnalysis\IModuleSymbol $symbol
     * @return void
     */
    public function VisitModule($symbol) {}

    /**
     * @param \Microsoft\CodeAnalysis\INamedTypeSymbol $symbol
     * @return void
     */
    public function VisitNamedType($symbol) {}

    /**
     * @param \Microsoft\CodeAnalysis\INamespaceSymbol $symbol
     * @return void
     */
    public function VisitNamespace($symbol) {}

    /**
     * @param \Microsoft\CodeAnalysis\IParameterSymbol $symbol
     * @return void
     */
    public function VisitParameter($symbol) {}

    /**
     * @param \Microsoft\CodeAnalysis\IPointerTypeSymbol $symbol
     * @return void
     */
    public function VisitPointerType($symbol) {}

    /**
     * @param \Microsoft\CodeAnalysis\IFunctionPointerTypeSymbol $symbol
     * @return void
     */
    public function VisitFunctionPointerType($symbol) {}

    /**
     * @param \Microsoft\CodeAnalysis\IPropertySymbol $symbol
     * @return void
     */
    public function VisitProperty($symbol) {}

    /**
     * @param \Microsoft\CodeAnalysis\IRangeVariableSymbol $symbol
     * @return void
     */
    public function VisitRangeVariable($symbol) {}

    /**
     * @param \Microsoft\CodeAnalysis\ITypeParameterSymbol $symbol
     * @return void
     */
    public function VisitTypeParameter($symbol) {}

}
