<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.CustomModifier
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class CustomModifier implements \Microsoft\Cci\ICustomModifier
{
    /**
     * @var bool
     * If true, a language may use the modified storage location without being aware of the meaning of the modification, modopt vs. modreq.
     */
    public $IsOptional;

    /**
     * @var \Microsoft\CodeAnalysis\INamedTypeSymbol
     * A type used as a tag that indicates which type of modification applies.
     */
    public $Modifier;

    /**
     * @return bool
     */
    public function get_IsOptional() {}

    /**
     * A type used as a tag that indicates which type of modification applies to the storage location.
     * @param \Microsoft\CodeAnalysis\Emit\EmitContext $context
     * @return \Microsoft\Cci\ITypeReference
     */
    public function GetModifier($context) {}

}
