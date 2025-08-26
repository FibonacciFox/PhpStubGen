<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.DataFlowAnalysis
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides information about how data flows into and out of a region. This information is returned from a call to , or one of its language-specific overloads, where you pass the first and last statements of the region as parameters. "Inside" means those statements or ones between them. "Outside" are any other statements of the same method.
 */
abstract class DataFlowAnalysis
{
    /**
     * @var bool
     * Returns true iff analysis was successful.  Analysis can fail if the region does not properly span a single expression, a single statement, or a contiguous series of statements within the enclosing block.
     */
    public $Succeeded;

}
