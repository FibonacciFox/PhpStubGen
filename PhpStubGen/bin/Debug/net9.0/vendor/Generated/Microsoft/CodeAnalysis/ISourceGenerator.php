<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.ISourceGenerator
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The base interface required to implement a source generator
 */
interface ISourceGenerator
{
    /**
     * Called before generation occurs. A generator can use the to register callbacks required to perform generation.
     * @param \Microsoft\CodeAnalysis\InitializationContext $context The  to register callbacks on
     * @return void
     */
    public function Initialize($context);

    /**
     * Called to perform source generation. A generator can use the to add source files via the method.
     * @param \Microsoft\CodeAnalysis\SourceGeneratorContext $context The  to add source to
     * @return void
     */
    public function Execute($context);

}
