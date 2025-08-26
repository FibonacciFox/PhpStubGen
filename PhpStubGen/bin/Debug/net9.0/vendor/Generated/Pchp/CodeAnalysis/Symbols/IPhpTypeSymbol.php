<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\Symbols;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.Symbols.IPhpTypeSymbol
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A symbol representing PHP type in CLR.
 */
interface IPhpTypeSymbol extends \Microsoft\CodeAnalysis\INamedTypeSymbol
{
    /**
     * @property \Devsense\PHP\Syntax\QualifiedName $FullName Gets fully qualified name of the class.
     * @property bool $IsTrait Gets value indicating the class is declared as a trait.
     * @property int $AutoloadFlag Indicates how the type is being autoloaded in runtime: - 0: the class is not set for autoloading - 1: type is autoloaded - 2: type is autoloaded and the containing script does not have any sideeffects
     * @property \Microsoft\CodeAnalysis\IFieldSymbol $ContextStore Optional. A field holding a reference to current runtime context. Is of type Context.
     * @property \Microsoft\CodeAnalysis\IFieldSymbol $RuntimeFieldsStore Optional. A field holding array of the class runtime fields. Is of type PhpArray.
     * @property \Microsoft\CodeAnalysis\IMethodSymbol $InstanceConstructorFieldsOnly Optional. A .ctor that does not make call to PHP constructor. This method is expected to be declared with protected visibility and used in context of a derived class constructor, since in PHP user calls PHP constructor explicitly.
     */
}
