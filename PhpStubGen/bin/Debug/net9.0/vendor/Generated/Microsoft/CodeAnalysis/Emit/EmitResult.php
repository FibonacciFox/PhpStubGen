<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Emit;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Emit.EmitResult
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The result of the Compilation.Emit method.
 */
class EmitResult
{
    /**
     * @var bool
     * True if the compilation successfully produced an executable. If false then the diagnostics should include at least one error diagnostic indicating the cause of the failure.
     */
    public $Success;

}
