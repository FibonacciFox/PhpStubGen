<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\Semantics;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.Semantics.IBoundTypeRef
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides a type reference and binding to .
 */
interface IBoundTypeRef extends \Pchp\CodeAnalysis\Semantics\IPhpOperation
{
    /**
     * @property bool $IsNullable Gets value indicting that the type allows a NULL reference.
     * @property bool $IsObject Gets value indicating whether the type represents an object (class or interface) and not a primitive type.
     * @property bool $IsArray Gets value indicating whether the type represents an array.
     * @property bool $IsPrimitiveType Gets value indicating whether the type represents a primitive type.
     * @property bool $IsLambda Gets value indicating whether the type represents a lambda function.
     * @property \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask $LambdaReturnType Gets type information of lambda return value. This value is valid for callables.
     * @property \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask $ElementType Gets merged type information of array items values.
     */
    /**
     * Gets type mask of the type reference in given context.
     * @param \Pchp\CodeAnalysis\FlowAnalysis\TypeRefContext $ctx
     * @return \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask
     */
    public function GetTypeRefMask($ctx);

    /**
     * Transfers this type reference to the target type context. The method may return this instance, it cannot return null.
     * @param \Pchp\CodeAnalysis\FlowAnalysis\TypeRefContext $source
     * @param \Pchp\CodeAnalysis\FlowAnalysis\TypeRefContext $target
     * @return \Pchp\CodeAnalysis\Semantics\IBoundTypeRef
     */
    public function Transfer($source, $target);

    /**
     * Resolve  if possible. Can be null.
     * @param \Pchp\CodeAnalysis\PhpCompilation $compilation
     * @return \Microsoft\CodeAnalysis\ITypeSymbol
     */
    public function ResolveTypeSymbol($compilation);

}
