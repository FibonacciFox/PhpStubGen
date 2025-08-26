<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.NullableContextExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class NullableContextExtensions
{
    /**
     * Returns whether nullable warnings are enabled for this context.
     * @param \Microsoft\CodeAnalysis\NullableContext $context
     * @return bool
     */
    public static function WarningsEnabled($context) {}

    /**
     * Returns whether nullable annotations are enabled for this context.
     * @param \Microsoft\CodeAnalysis\NullableContext $context
     * @return bool
     */
    public static function AnnotationsEnabled($context) {}

    /**
     * Returns whether the nullable warning state was inherited from the project default for this file type.
     * @param \Microsoft\CodeAnalysis\NullableContext $context
     * @return bool
     */
    public static function WarningsInherited($context) {}

    /**
     * Returns whether the nullable annotation state was inherited from the project default for this file type.
     * @param \Microsoft\CodeAnalysis\NullableContext $context
     * @return bool
     */
    public static function AnnotationsInherited($context) {}

}
