<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\Symbols;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.Symbols.IPhpScriptTypeSymbol
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IPhpScriptTypeSymbol extends \Microsoft\CodeAnalysis\INamedTypeSymbol
{
    /**
     * @property \Microsoft\CodeAnalysis\IMethodSymbol $MainMethod Gets method symbol representing the script entry point. The method's signature corresponds to runtime:Context.MainDelegate (Context ctx, PhpArray locals, object @this, RuntimeTypeHandle self).
     * @property string $RelativeFilePath Script's relative path to the application root.
     */
}
