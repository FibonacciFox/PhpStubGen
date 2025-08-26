<?php
declare(strict_types=1);

namespace Microsoft\Cci;

/**
 * Stub generated from .NET type Microsoft.Cci.ICustomModifier
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Modifies the set of allowed values for a type, or the semantics of operations allowed on those values. Custom modifiers are not associated directly with types, but rather with typed storage locations for values.
 */
interface ICustomModifier
{
    /**
     * @property bool $IsOptional If true, a language may use the modified storage location without being aware of the meaning of the modification.
     */
    /**
     * A type used as a tag that indicates which type of modification applies to the storage location.
     * @param \Microsoft\CodeAnalysis\Emit\EmitContext $context
     * @return \Microsoft\Cci\ITypeReference
     */
    public function GetModifier($context);

}
